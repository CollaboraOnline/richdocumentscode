<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/coolwsd-pidfile.php
 * Requires Linux and the posix extension. Checks which files in the temporary directory count as
 * the pid file of a coolwsd that an earlier release started. The case of a file of another user
 * needs root, and is skipped otherwise.
 */

require dirname(__DIR__) . '/lib/HostFile.php';
require dirname(__DIR__) . '/lib/Coolwsd.php';

if (($argv[1] ?? '') === '--pid') {
    echo \OCA\RichDocumentsCODE\Coolwsd::pidFromFile();
    exit(0);
}

$tmpDir = sys_get_temp_dir() . '/richdocumentscode-pidfile-' . getmypid();
mkdir($tmpDir, 0700);
register_shutdown_function(function () use ($tmpDir) {
    exec('rm -rf ' . escapeshellarg($tmpDir));
});
$pidFile = "$tmpDir/coolwsd.pid";

// The pid that a new PHP process reads from the pid file, or null when it does not answer in 5 s
function pid_from_file(): ?string
{
    global $tmpDir;
    $process = proc_open([PHP_BINARY, '-d', "upload_tmp_dir=$tmpDir", __FILE__, '--pid'],
        [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes);
    for ($i = 0; $i < 50 && proc_get_status($process)['running']; $i++) {
        usleep(100000);
    }
    $answered = !proc_get_status($process)['running'];
    if (!$answered) {
        proc_terminate($process, 9);
    }
    $output = $answered ? stream_get_contents($pipes[1]) : null;
    proc_close($process);
    return $output;
}

// name, what makes the pid file, expected pid
$cases = [
    ['no pid file', fn () => null, '0'],
    ['regular file of this user', fn () => file_put_contents($pidFile, "4242\n"), '4242'],
    ['empty file', fn () => file_put_contents($pidFile, ''), '0'],
    ['named pipe', fn () => posix_mkfifo($pidFile, 0644), '0'],
    ['symbolic link to a file of this user', function () use ($pidFile, $tmpDir) {
        file_put_contents("$tmpDir/target", '4242');
        symlink("$tmpDir/target", $pidFile);
    }, '0'],
    ['directory', fn () => mkdir($pidFile), '0'],
];
if (posix_geteuid() === 0) {
    $cases[] = ['regular file of another user', function () use ($pidFile, $tmpDir) {
        chmod($tmpDir, 0755);
        file_put_contents($pidFile, '4242');
        chmod($pidFile, 0644);
        chown($pidFile, 1);
    }, '0'];
} else {
    echo "SKIP: regular file of another user\n";
}

$failures = 0;
foreach ($cases as [$name, $make, $expected]) {
    exec('rm -rf ' . escapeshellarg($pidFile));
    $make();
    $pid = pid_from_file();
    $passed = $pid === $expected;
    if (!$passed) {
        $failures++;
    }
    printf("%s: %s (expected %s, got %s)\n", $passed ? 'PASS' : 'FAIL', $name, $expected, $pid ?? 'no answer in 5 s');
}
exit($failures === 0 ? 0 : 1);
