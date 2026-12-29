<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/hostconfig-options.php
 * Requires PHP 8.1. Checks which coolwsd settings HostConfig takes from the coolwsd_options setting,
 * and that its warnings do not hold the values. Nextcloud is replaced by stubs.
 */

namespace OCP {
    interface IConfig {}
    interface IURLGenerator {}
    interface IAppConfig
    {
        public function getValueString(string $app, string $key): string;
    }
}

namespace Psr\Log {
    interface LoggerInterface {}
}

namespace {
    require dirname(__DIR__) . '/lib/HostFile.php';
    require dirname(__DIR__) . '/lib/HostConfig.php';

    // The options and the warnings for a coolwsd_options setting, or null for one of another type
    function options_of(?string $setting): array
    {
        $appConfig = new class($setting) implements \OCP\IAppConfig {
            public function __construct(private ?string $setting) {}
            public function getValueString(string $app, string $key): string
            {
                return $this->setting ?? throw new \Exception('conflict with value type from database');
            }
        };
        $hostConfig = new \OCA\RichDocumentsCODE\HostConfig(
            new class implements \OCP\IConfig {},
            $appConfig,
            new class implements \Psr\Log\LoggerInterface {},
            new class implements \OCP\IURLGenerator {},
        );
        $options = (new \ReflectionMethod($hostConfig, 'options'))->invoke($hostConfig, 'richdocumentscode');
        return [$options, (new \ReflectionProperty($hostConfig, 'warnings'))->getValue($hostConfig)];
    }

    // name, setting, expected options, expected number of warnings
    $cases = [
        ['no setting', '', [], 0],
        ['empty object', '{}', [], 0],
        ['true, number and text', '{"languagetool.enabled": true, "per_document.idle_timeout_secs": 600, "logging.level": "error"}',
            ['languagetool.enabled' => 'true', 'per_document.idle_timeout_secs' => '600', 'logging.level' => 'error'], 0],
        ['one of two is not allowed', '{"net.listen": "any", "deepl.enabled": false}', ['deepl.enabled' => 'false'], 1],
        ['value that does not fit', '{"deepl.auth_key": "secret key"}', [], 1],
        ['value with a dollar sign', '{"deepl.auth_key": "secret$key", "deepl.enabled": true}', ['deepl.enabled' => 'true'], 1],
        ['nested object', '{"languagetool": {"enabled": true}}', [], 1],
        ['null and number as a name', '{"logging.level": null, "1": "a"}', [], 2],
        ['not JSON', 'languagetool.enabled=secret', [], 1],
        ['JSON list', '["secret"]', [], 1],
        ['setting of another type', null, [], 1],
    ];
    $failures = 0;
    foreach ($cases as [$name, $setting, $expected, $warningCount]) {
        [$options, $warnings] = options_of($setting);
        $passed = $options === $expected && count($warnings) === $warningCount
            && !str_contains(implode($warnings), 'secret');
        if (!$passed) {
            $failures++;
        }
        printf("%s: %s\n", $passed ? 'PASS' : 'FAIL', $name);
        if (!$passed) {
            var_dump($options, $warnings);
        }
    }
    exit($failures === 0 ? 0 : 1);
}
