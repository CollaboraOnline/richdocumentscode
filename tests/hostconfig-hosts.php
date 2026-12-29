<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/hostconfig-hosts.php
 * Requires PHP 8.1. Checks which hosts HostConfig gives coolwsd as WOPI hosts and as data sources,
 * for the trusted domains and the callback URL of Nextcloud Office. Nextcloud is replaced by stubs.
 */

namespace OCP {
    interface IConfig {}
    interface IURLGenerator {}
    interface IAppConfig {}
}

namespace Psr\Log {
    interface LoggerInterface {}
}

namespace {
    class OC
    {
        public static string $SERVERROOT = '/nonexistent';
        public static string $WEBROOT = '';
    }

    require dirname(__DIR__) . '/lib/HostFile.php';
    require dirname(__DIR__) . '/lib/HostConfig.php';

    // The WOPI hosts, the data source hosts and the number of warnings for the trusted domains and
    // the wopi_callback_url setting
    function hosts_of(array $trustedDomains, string $callbackUrl): array
    {
        $config = new class($trustedDomains) implements \OCP\IConfig {
            public function __construct(private array $trustedDomains) {}
            public function getSystemValue(string $key, $default = '')
            {
                return $key === 'trusted_domains' ? $this->trustedDomains : $default;
            }
            public function getSystemValueString(string $key, string $default = ''): string
            {
                return ['datadirectory' => '/data', 'instanceid' => 'test'][$key] ?? $default;
            }
        };
        $appConfig = new class($callbackUrl) implements \OCP\IAppConfig {
            public function __construct(private string $callbackUrl) {}
            public function getValueString(string $app, string $key): string
            {
                return "$app/$key" === 'richdocuments/wopi_callback_url' ? $this->callbackUrl : '';
            }
        };
        $hostConfig = new \OCA\RichDocumentsCODE\HostConfig($config, $appConfig,
            new class implements \Psr\Log\LoggerInterface {}, new class implements \OCP\IURLGenerator {});
        $settings = $hostConfig->settings();
        $warnings = (new \ReflectionProperty($hostConfig, 'warnings'))->getValue($hostConfig);
        return [$settings['wopiHosts'], $settings['lokAllowHosts'], count($warnings),
            \OCA\RichDocumentsCODE\HostFile::isValid($settings)];
    }

    $cloud = 'cloud\.example\.com';
    // name, trusted domains, callback URL, expected WOPI hosts, data source hosts and warnings
    $cases = [
        ['one trusted domain', ['cloud.example.com'], '', [$cloud], [$cloud], 0],
        ['trusted domain with a wildcard', ['*.example.com'], '', ['[-.a-zA-Z0-9]*\.example\.com'], ['[-.a-zA-Z0-9]*\.example\.com'], 0],
        ['callback URL', ['cloud.example.com'], 'https://internal.example.com/', ['internal\.example\.com'], [$cloud, 'internal\.example\.com'], 0],
        ['callback URL with an address and a port', ['cloud.example.com'], 'http://10.0.0.5:8080/nextcloud', ['10\.0\.0\.5'], [$cloud, '10\.0\.0\.5'], 0],
        ['callback URL with a wildcard as its host', ['cloud.example.com'], 'https://*/', [$cloud], [$cloud], 1],
        ['callback URL with a wildcard in its host', ['cloud.example.com'], 'https://*.example.com/', [$cloud], [$cloud], 1],
        ['callback URL with wildcards around a letter', ['cloud.example.com'], 'https://*e*/', [$cloud], [$cloud], 1],
    ];
    $failures = 0;
    foreach ($cases as [$name, $trustedDomains, $callbackUrl, $wopiHosts, $dataHosts, $warningCount]) {
        $result = hosts_of($trustedDomains, $callbackUrl);
        $passed = $result === [$wopiHosts, $dataHosts, $warningCount, true];
        if (!$passed) {
            $failures++;
        }
        printf("%s: %s\n", $passed ? 'PASS' : 'FAIL', $name);
        if (!$passed) {
            echo json_encode($result, JSON_UNESCAPED_SLASHES), "\n";
        }
    }
    exit($failures === 0 ? 0 : 1);
}
