<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * The parts of Nextcloud that HostConfig needs, for the tests that run it without Nextcloud.
 */

namespace OCP {
    interface IConfig
    {
        public function getSystemValueString(string $key, string $default = ''): string;
    }
    interface IURLGenerator {}
    interface IAppConfig
    {
        public function getValueString(string $app, string $key): string;
        public function getValueInt(string $app, string $key): int;
    }
}

namespace Psr\Log {
    interface LoggerInterface {}
}

namespace {
    class OC
    {
        public static string $SERVERROOT = '/nonexistent';
    }

    // HostConfig with a port setting, which is stored as a string, or as a number that is not an
    // integer when it starts with "float:"
    function host_config(string $port, string $dataDir): \OCA\RichDocumentsCODE\HostConfig
    {
        $config = new class($dataDir) implements \OCP\IConfig {
            public function __construct(private string $dataDir) {}
            public function getSystemValueString(string $key, string $default = ''): string
            {
                return ['datadirectory' => $this->dataDir, 'instanceid' => 'test'][$key] ?? $default;
            }
        };
        $appConfig = new class($port) implements \OCP\IAppConfig {
            public function __construct(private string $port) {}
            public function getValueString(string $app, string $key): string
            {
                if ($key === 'port' && str_starts_with($this->port, 'float:')) {
                    throw new \Exception('conflict with value type from database');
                }
                return $key === 'port' ? $this->port : '';
            }
            public function getValueInt(string $app, string $key): int
            {
                throw new \Exception('conflict with value type from database');
            }
        };
        return new \OCA\RichDocumentsCODE\HostConfig($config, $appConfig,
            new class implements \Psr\Log\LoggerInterface {}, new class implements \OCP\IURLGenerator {});
    }

    // Moves the app to the port and returns the warnings
    function update_port(string $port, string $dataDir): array
    {
        $hostConfig = host_config($port, $dataDir);
        (new \ReflectionMethod($hostConfig, 'updatePort'))->invoke($hostConfig);
        return (new \ReflectionProperty($hostConfig, 'warnings'))->getValue($hostConfig);
    }
}
