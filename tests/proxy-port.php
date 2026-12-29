<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/proxy-port.php
 * Requires PHP 8.1, Linux, the posix extension, bash, fontconfig, and unused localhost TCP ports 9983
 * and 9984. Runs two copies of the app that share a user and a temporary directory, as those of two
 * Nextcloud servers on one machine, and checks that each has a coolwsd on its own port. The AppImage
 * and coolwsd are fake.
 */

if (($argv[1] ?? '') === '--request') {
    if (!function_exists('getallheaders')) {
        function getallheaders() { return []; }
    }
    $_SERVER = ['QUERY_STRING' => $argv[3] ?? 'req=/hosting/discovery', 'REQUEST_METHOD' => 'GET', 'SERVER_PROTOCOL' => 'HTTP/1.1',
        'HTTP_HOST' => 'localhost', 'REMOTE_ADDR' => '127.0.0.1', 'SCRIPT_NAME' => '/proxy.php'] + $_SERVER;
    require $argv[2] . '/proxy.php';
    exit(0);
}
// Moves the app to the port setting given and prints the warnings, or disables the app
if (in_array($argv[1] ?? '', ['--update', '--disable'], true)) {
    require __DIR__ . '/hostconfig-stubs.php';
    require $argv[2] . '/lib/HostFile.php';
    require $argv[2] . '/lib/Coolwsd.php';
    require $argv[2] . '/lib/HostConfig.php';
    $dataDir = dirname($argv[2]) . '/data-' . basename($argv[2]);
    if ($argv[1] === '--disable') {
        host_config($argv[3], $dataDir)->disable();
    } else {
        echo json_encode(update_port($argv[3], $dataDir));
    }
    exit(0);
}

foreach ([9983, 9984] as $port) {
    if (@fsockopen('127.0.0.1', $port, $errno, $error, 1)) {
        fwrite(STDERR, "Something listens on localhost:$port; not running the test.\n");
        exit(1);
    }
}

$tmpDir = sys_get_temp_dir() . '/richdocumentscode-port-' . getmypid();
$base = "$tmpDir/richdocumentscode-" . posix_geteuid();
$started = [];
register_shutdown_function(function () use ($tmpDir, &$started) {
    foreach ($started as $pid) {
        posix_kill($pid, 9);
    }
    exec('rm -rf ' . escapeshellarg($tmpDir));
});
mkdir($tmpDir, 0700);

$coolwsd = '#!' . PHP_BINARY . <<<'EOF'

<?php
foreach ($argv as $arg) {
    if (strpos($arg, '--pidfile=') === 0) {
        $pidFile = substr($arg, strlen('--pidfile='));
    }
    if (strpos($arg, '--port=') === 0) {
        $port = substr($arg, strlen('--port='));
    }
}
$server = stream_socket_server("tcp://127.0.0.1:$port", $errno, $error) or exit(1);
file_put_contents($pidFile, getmypid());
while (true) {
    $connection = @stream_socket_accept($server, 3600);
    if (!$connection) {
        continue;
    }
    while (($line = fgets($connection)) !== false && rtrim($line) !== '') {
    }
    $body = json_encode(['pid' => getmypid(), 'port' => $port]);
    fwrite($connection, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nContent-Length: " . strlen($body) . "\r\n\r\n$body");
    fclose($connection);
}
EOF;

function run(array $arguments, ?string $uploadDir = null): string
{
    global $tmpDir;
    $process = proc_open(array_merge([PHP_BINARY, '-d', 'upload_tmp_dir=' . ($uploadDir ?? $tmpDir), __FILE__], $arguments),
        [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['file', "$tmpDir/errors", 'a']], $pipes);
    $output = stream_get_contents($pipes[1]);
    proc_close($process);
    return $output;
}

function write_settings(string $dir, string $app): void
{
    global $tmpDir;
    @mkdir($dir, 0700);
    file_put_contents("$dir/coolwsd-hosts.json", json_encode([
        'wopiHosts' => ['localhost'], 'wopiGroupHost' => 'localhost', 'lokAllowHosts' => [], 'fontConfigUrl' => '',
        'appDirectory' => "$tmpDir/$app", 'enabledPath' => enabled_path($app),
    ], JSON_UNESCAPED_SLASHES));
}

function enabled_path(string $app): string
{
    global $tmpDir;
    return "$tmpDir/data-$app/appdata_test/$app/enabled";
}

// The pid and port of the coolwsd that answers the app
function answer(string $app): array
{
    global $tmpDir, $started;
    $output = run(['--request', "$tmpDir/$app"]);
    $answer = json_decode($output, true);
    if (!isset($answer['pid'], $answer['port'])) {
        file_put_contents("$tmpDir/errors", "No answer from the coolwsd of $app: $output\n", FILE_APPEND);
        return ['pid' => 0, 'port' => ''];
    }
    $started[] = $answer['pid'];
    return $answer;
}

function is_alive(int $pid): bool
{
    $state = $pid > 0 ? @file_get_contents("/proc/$pid/stat") : false;
    return $state !== false && !preg_match('/\) Z /', $state);
}

function wait_until_gone(int $pid): bool
{
    for ($i = 0; $i < 50 && is_alive($pid); $i++) {
        usleep(100000);
    }
    return !is_alive($pid);
}

foreach (['one', 'two'] as $app) {
    mkdir("$tmpDir/$app/collabora", 0700, true);
    copy(dirname(__DIR__) . '/proxy.php', "$tmpDir/$app/proxy.php");
    exec('cp -r ' . escapeshellarg(dirname(__DIR__) . '/lib') . ' ' . escapeshellarg("$tmpDir/$app"));
    file_put_contents("$tmpDir/$app/collabora/coolwsd", $coolwsd);
    chmod("$tmpDir/$app/collabora/coolwsd", 0755);
    // It ends without an error when coolwsd is asked to stop, as the real one does
    file_put_contents("$tmpDir/$app/collabora/Collabora_Online.AppImage",
        "#!/bin/sh\n[ -n \"\$LD_TRACE_LOADED_OBJECTS\" ] && exit 0\necho launch >> \"\$(dirname \"\$0\")/launches\"\n\"\$(dirname \"\$0\")/coolwsd\" --port=\"\${COOLWSD_PORT:-9983}\" \"\$@\"\nexit 0\n");
    chmod("$tmpDir/$app/collabora/Collabora_Online.AppImage", 0755);
    mkdir(dirname(enabled_path($app)), 0700, true);
    touch(enabled_path($app));
}

$checks = [];

// Both on the default port at first, where the second one takes the port over
write_settings($base, 'two');
$shared = answer('two');
$checks['no setting: coolwsd is on port 9983'] = $shared['port'] === '9983' && $shared['pid'] > 0;

$update = json_decode(run(['--update', "$tmpDir/two", '9984']), true);
$checks['new port: no warning'] = $update === [];
$checks['new port: coolwsd on the earlier port was stopped'] = wait_until_gone($shared['pid']);
$checks['new port: the settings on the earlier port are gone'] = !file_exists("$base/coolwsd-hosts.json");
write_settings("$base-9984", 'two');
$two = answer('two');
$checks['new port: coolwsd is on port 9984'] = $two['port'] === '9984';

write_settings($base, 'one');
$one = answer('one');
$checks['other app: its coolwsd is on port 9983'] = $one['port'] === '9983';
$checks['other app: both run'] = $one['pid'] !== $two['pid'] && is_alive($one['pid']) && is_alive($two['pid']);
$checks['both answer again from the same coolwsd'] = answer('one') === $one && answer('two') === $two;

// Without the pid file coolwsd is found by its name
unlink("$base-9984/coolwsd.pid");
unlink(enabled_path('two'));
run(['--request', "$tmpDir/two"]);
$checks['disabled app: its coolwsd was stopped'] = wait_until_gone($two['pid']);
$checks['disabled app: the other coolwsd runs on'] = is_alive($one['pid']);
touch(enabled_path('two'));

// A coolwsd of the other server on the default port is left alone when this app moves there
$two = answer('two');
$update = json_decode(run(['--update', "$tmpDir/two", '']), true);
$checks['back to the default: coolwsd on port 9984 was stopped'] = $two['port'] === '9984' && wait_until_gone($two['pid']);
$checks['back to the default: the other coolwsd runs on'] = is_alive($one['pid']) && file_exists("$base/coolwsd-hosts.json");
$update = json_decode(run(['--update', "$tmpDir/two", '9984']), true);
$checks['away again: the other coolwsd runs on'] = is_alive($one['pid']) && file_exists("$base/coolwsd-hosts.json");

// A start under way on the port the app is to leave keeps it there
run(['--update', "$tmpDir/two", '']);
touch("$base/coolwsd.lock");
run(['--update', "$tmpDir/two", '9984']);
$checks['start under way: the app stays on its port'] = glob("$base/port-*") === [];
unlink("$base/coolwsd.lock");
run(['--update', "$tmpDir/two", '9984']);
$checks['start ended: the app moves'] = count(glob("$base/port-*")) === 1;

// occ, with a temporary directory that has no port file, stops the coolwsd of the app it disables
write_settings("$base-9984", 'two');
$two = answer('two');
mkdir("$tmpDir/other", 0700);
run(['--disable', "$tmpDir/two", '9984'], "$tmpDir/other");
$checks['disabled with occ: its coolwsd was stopped'] = $two['port'] === '9984' && wait_until_gone($two['pid']);
$checks['disabled with occ: the other coolwsd runs on'] = is_alive($one['pid']);
touch(enabled_path('two'));

// An AppImage that always uses the default port, which is free
posix_kill($one['pid'], 15);
wait_until_gone($one['pid']);
write_settings("$base-9984", 'two');
$appImage = "$tmpDir/two/collabora/Collabora_Online.AppImage";
$script = file_get_contents($appImage);
file_put_contents($appImage, str_replace('"${COOLWSD_PORT:-9983}"', '9983', $script));
$output = run(['--request', "$tmpDir/two"]);
$checks['old AppImage: the error tells why'] = str_contains($output, 'its AppImage is too old for the port setting');
$checks['old AppImage: its coolwsd was stopped'] = wait_until_gone((int)@file_get_contents("$base-9984/coolwsd.pid"));
file_put_contents($appImage, $script);
$one = answer('one');

// Another program has the port of the app, and no coolwsd of the app runs
@unlink("$base-9984/coolwsd.failed");
$other = stream_socket_server('tcp://127.0.0.1:9984', $errno, $error);
$output = run(['--request', "$tmpDir/two"]);
$received = '';
while ($connection = @stream_socket_accept($other, 0)) {
    stream_set_timeout($connection, 0, 200000);
    $received .= fread($connection, 8192);
    fclose($connection);
}
fclose($other);
$checks['port of another program: the error names the port'] = str_contains($output, 'Another program listens on port 9984');
$checks['port of another program: it gets no request'] = $received === '';
$checks['port of another program: no start lock left behind'] = !file_exists("$base-9984/coolwsd.lock");
$two = answer('two');
$checks['port free again: coolwsd starts there'] = $two['port'] === '9984';
posix_kill($two['pid'], 15);
wait_until_gone($two['pid']);

// A program of another user takes the port while the coolwsd of the app is starting, which does
// not listen yet. The process that stands for that coolwsd ends when its input is closed.
if (posix_geteuid() === 0) {
    mkdir("$tmpDir/starting");
    file_put_contents("$tmpDir/starting/coolwsd", "#!/bin/sh\nread line\n");
    chmod("$tmpDir/starting/coolwsd", 0755);
    $starting = proc_open(["$tmpDir/starting/coolwsd", '--port=9984'], [0 => ['pipe', 'r']], $startingPipes);
    $listener = proc_open([PHP_BINARY, __DIR__ . '/coolwsd-listener.php', '--listen', '127.0.0.1:9984', '1'],
        [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']], $listenerPipes);
    $ready = fgets($listenerPipes[1]);
    stream_set_blocking($listenerPipes[1], false);
    $request = proc_open([PHP_BINARY, '-d', "upload_tmp_dir=$tmpDir", __FILE__, '--request', "$tmpDir/two"],
        [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['file', "$tmpDir/errors", 'a']], $requestPipes);
    sleep(3);
    $checks['port of another user while coolwsd starts: the request waits'] = $ready === "ready\n" && proc_get_status($request)['running'];
    fclose($startingPipes[0]);
    proc_close($starting);
    $output = stream_get_contents($requestPipes[1]);
    proc_close($request);
    $checks['port of another user while coolwsd starts: the error names the port'] = str_contains($output, 'Another program listens on port 9984');
    $checks['port of another user while coolwsd starts: it gets no request'] = (string)stream_get_contents($listenerPipes[1]) === '';
    proc_terminate($listener, 9);
    proc_close($listener);
} else {
    echo "SKIP: port of another user while coolwsd starts\n";
}

// The temporary directory was emptied: first only this app has no port file and settings, and the
// other one runs on the default port, then there are no settings at all
exec("rm -rf $base-9984 $base/port-*");
$checks['emptied directory: no request goes to the coolwsd of the other app'] = str_contains(run(['--request', "$tmpDir/two"]), 'Open any Nextcloud page');
$checks['emptied directory: the other app still works'] = answer('one') === $one;
unlink("$base/coolwsd-hosts.json");
unlink("$base/coolwsd-hosts-started.json");
$checks['no settings: no request goes to what listens on the port'] = str_contains(run(['--request', "$tmpDir/two"]), 'Open any Nextcloud page');

// The settings on the port are those of the other app, and nothing listens there
write_settings($base, 'one');
posix_kill($one['pid'], 15);
wait_until_gone($one['pid']);
$launches = count((array)@file("$tmpDir/two/collabora/launches"));
$output = run(['--request', "$tmpDir/two", 'status']);
sleep(1);
$checks['settings of the other app: the status is starting'] = $output === '{"status":"starting"}';
$checks['settings of the other app: this app starts no coolwsd with them'] = count((array)@file("$tmpDir/two/collabora/launches")) === $launches;
$output = run(['--request', "$tmpDir/two"]);
$checks['settings of the other app: a request asks to open a Nextcloud page'] = str_contains($output, 'Open any Nextcloud page');

foreach (['float:9984', '80', '65536', '99840', '09984', '9984 x', 'abc', '-9984'] as $value) {
    $warnings = json_decode(run(['--update', "$tmpDir/two", $value]), true);
    $checks["\"$value\" is refused with a warning"] = is_array($warnings) && count($warnings) === 1 && glob("$base/port-*") === [];
}

$failures = 0;
foreach ($checks as $name => $passed) {
    if (!$passed) {
        $failures++;
    }
    printf("%s: %s\n", $passed ? 'PASS' : 'FAIL', $name);
}
if ($failures) {
    fwrite(STDERR, (string)@file_get_contents("$tmpDir/errors"));
}
exit($failures === 0 ? 0 : 1);
