<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/coolwsd-listener.php
 * Requires Linux, the posix extension and an unused localhost TCP port 9985. Checks that Coolwsd
 * tells which user owns the socket that listens on a port. The cases with another user need root,
 * and are skipped otherwise.
 */

// A program that listens at the address as the user given, and prints a line when it is ready and
// one for each connection that sends something
if (($argv[1] ?? '') === '--listen') {
    if ((int)$argv[3] !== posix_geteuid()) {
        posix_setgid((int)$argv[3]);
        posix_setuid((int)$argv[3]);
    }
    $server = stream_socket_server('tcp://' . $argv[2], $errno, $error) or exit(1);
    echo "ready\n";
    while (true) {
        $connection = @stream_socket_accept($server, 3600);
        if (!$connection) {
            continue;
        }
        stream_set_timeout($connection, 0, 300000);
        if ((string)fread($connection, 8192) !== '') {
            echo "request\n";
        }
        fclose($connection);
    }
}

require dirname(__DIR__) . '/lib/HostFile.php';
require dirname(__DIR__) . '/lib/Coolwsd.php';

$port = 9985;
$me = posix_geteuid();
// name, address to listen at (null for none), user, expected owners
$cases = [
    ['nothing listens', null, $me, []],
    ['this user listens on 127.0.0.1', '127.0.0.1', $me, [$me]],
    ['this user listens on every address', '0.0.0.0', $me, [$me]],
    ['this user listens on every IPv6 and IPv4 address', '[::]', $me, [$me]],
    ['this user listens on another port', '127.0.0.1:9986', $me, []],
];
if ($me === 0) {
    $cases[] = ['another user listens on 127.0.0.1', '127.0.0.1', 1, [1]];
    $cases[] = ['another user listens on every address', '0.0.0.0', 1, [1]];
} else {
    echo "SKIP: the cases with another user\n";
}

$failures = 0;
foreach ($cases as [$name, $address, $uid, $expected]) {
    $listener = null;
    if ($address !== null) {
        $address .= str_contains($address, ':9') ? '' : ":$port";
        $listener = proc_open([PHP_BINARY, __FILE__, '--listen', $address, (string)$uid],
            [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes);
        if (fgets($pipes[1]) !== "ready\n") {
            // As where the machine has no IPv6
            echo "SKIP: $name, cannot listen at $address\n";
            proc_close($listener);
            continue;
        }
    }
    $uids = \OCA\RichDocumentsCODE\Coolwsd::listenerUids($port);
    if ($listener) {
        proc_terminate($listener, 9);
        proc_close($listener);
    }
    $passed = $uids === $expected;
    if (!$passed) {
        $failures++;
    }
    printf("%s: %s (expected %s, got %s)\n", $passed ? 'PASS' : 'FAIL', $name, json_encode($expected), json_encode($uids));
}
exit($failures === 0 ? 0 : 1);
