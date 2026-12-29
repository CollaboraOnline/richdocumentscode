<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Host settings for the tests whose fake CODE server runs already when proxy.php is called.
 */

// The test process itself is the fake CODE server, so it takes the name of coolwsd and writes the
// pid file that coolwsd writes
function run_as_coolwsd(string $settingsDir): void
{
    file_put_contents('/proc/self/comm', 'coolwsd');
    file_put_contents("$settingsDir/coolwsd.pid", getmypid());
}

// Makes a temporary directory with the settings of a coolwsd that was started with them, removes it
// at the end of the test and returns its path, which is for the upload_tmp_dir setting of PHP
function make_settings_directory(): string
{
    $tmpDir = sys_get_temp_dir() . '/richdocumentscode-settings-' . getmypid();
    $settingsDir = $tmpDir . '/richdocumentscode-' . posix_geteuid();
    mkdir($settingsDir, 0700, true);
    touch("$tmpDir/enabled");
    $settings = json_encode(['wopiHosts' => ['localhost'], 'wopiGroupHost' => 'localhost', 'lokAllowHosts' => [],
        'fontConfigUrl' => '', 'enabledPath' => "$tmpDir/enabled"], JSON_UNESCAPED_SLASHES);
    foreach (['coolwsd-hosts.json', 'coolwsd-hosts-started.json'] as $name) {
        file_put_contents("$settingsDir/$name", $settings);
    }
    run_as_coolwsd($settingsDir);
    register_shutdown_function(function () use ($tmpDir) {
        exec('rm -rf ' . escapeshellarg($tmpDir));
    });
    return $tmpDir;
}
