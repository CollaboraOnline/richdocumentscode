<?php
/*
 * Copyright (C) 2026 Collabora Productivity, Ltd.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *      http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace OCA\RichDocumentsCODE;

use OCP\IAppConfig;
use OCP\IConfig;
use OCP\IURLGenerator;
use Psr\Log\LoggerInterface;

// Works out the coolwsd settings in HostFile from Nextcloud's own configuration, which only an
// admin can change
class HostConfig
{
    // The warnings about the configuration from the last settings() call
    private array $warnings = [];

    public function __construct(
        private readonly IConfig $config,
        private readonly IAppConfig $appConfig,
        private readonly LoggerInterface $logger,
        private readonly IURLGenerator $urlGenerator,
    ) {
    }

    // The host of a trusted_domains or overwritehost entry, without a port, in lower case, or ""
    // when it is not a host name, an IPv4 address or an IPv6 address in brackets
    private static function hostOf(string $entry): string
    {
        $entry = strtolower(trim($entry));
        // An entry such as https://cloud.example.com never matches a request's host in Nextcloud
        if (str_contains($entry, '/'))
            return "";
        if (str_starts_with($entry, '['))
        {
            $end = strpos($entry, ']');
            if ($end === false)
                return "";
            $address = substr($entry, 1, $end - 1);
            return filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false ? $address : "";
        }
        // An IPv6 address may also be written without brackets, and then has no port
        if (substr_count($entry, ':') > 1)
            return filter_var($entry, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false ? $entry : "";
        $host = explode(':', $entry)[0];
        return preg_match('/^[-a-z0-9._*]+\z/', $host) && !str_contains($host, '..') ? $host : "";
    }

    // A regular expression matching the host as Nextcloud matches a trusted domain: a * stands for
    // any run of letters, digits, dots and hyphens, and everything else matches itself. In a host
    // with no letter, such as 192.168.*, a * stands for digits and dots only, so that it matches
    // addresses and not a name such as 192.168.1.example.com.
    private static function pattern(string $host): string
    {
        $wildcard = preg_match('/[a-z]/', $host) ? '[-.a-zA-Z0-9]*' : '[0-9.]*';
        $parts = array_map(fn ($part) => str_replace('.', '\\.', $part), explode('*', $host));
        return implode($wildcard, $parts);
    }

    private static function isLoopback(string $host): bool
    {
        return $host === 'localhost' || str_ends_with($host, '.localhost') || $host === '::1'
            || preg_match('/^127\.[0-9.]+$/', $host);
    }

    // The host of a trusted_domains or overwritehost entry, or "" with a warning when it has none
    private function usableHost(string $entry): string
    {
        $host = self::hostOf($entry);
        if ($host === "" && trim($entry) !== "")
            $this->warnings[] = "The trusted domain \"$entry\" is not a host name, so the built-in office server does not use it";
        return $host;
    }

    // A name made only of wildcards would match every host
    private function isSpecific(string $host): bool
    {
        if (preg_match('/[a-z0-9]/', $host))
            return true;
        $this->warnings[] = "The trusted domain \"$host\" matches every host, so the built-in office server does not use it";
        return false;
    }

    // coolwsd also accepts a WOPI host whose resolved address matches, so a pattern with no letter in
    // it, such as 192.168.*, would trust any name that resolves into that range
    private function isNotAddressRange(string $host): bool
    {
        if (!str_contains($host, '*') || preg_match('/[a-z]/', $host))
            return true;
        $this->warnings[] = "The trusted domain \"$host\" covers a range of addresses, so the built-in office server does not trust it as a WOPI host";
        return false;
    }

    private function urlHost(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);
        return is_string($host) ? self::hostOf($host) : "";
    }

    // The settings for coolwsd, or null when richdocuments uses another office server
    public function settings(): ?array
    {
        $appId = basename(dirname(__DIR__));
        $wopiUrl = $this->appConfig->getValueString('richdocuments', 'wopi_url');
        if ($wopiUrl !== '' && !str_contains(parse_url($wopiUrl, PHP_URL_PATH) ?? '', "/$appId/proxy.php"))
            return null;

        $entries = $this->config->getSystemValue('trusted_domains', []);
        $entries = is_array($entries) ? array_filter($entries, 'is_string') : [];
        $entries[] = (string)$this->config->getSystemValue('overwritehost', '');
        $nextcloudHosts = array_values(array_unique(array_filter(array_filter(array_map($this->usableHost(...), $entries)), $this->isSpecific(...))));

        // Nextcloud always answers on localhost, but the loopback is trusted as a WOPI host only
        // when it is all there is, as on a test install
        $namedHosts = array_values(array_filter($nextcloudHosts, $this->isNotAddressRange(...)));
        $wopiHosts = array_values(array_filter($namedHosts, fn ($host) => !self::isLoopback($host)));
        // Whether some entry was left out, by any of the rules above, and only the loopback is left
        $leftOut = array_filter($entries, fn ($entry) => trim($entry) !== "" && !in_array(self::hostOf($entry), $namedHosts, true));
        $onlyLoopbackLeft = $wopiHosts === [] && $leftOut !== [];
        if ($wopiHosts === [])
            $wopiHosts = $namedHosts ?: ['localhost'];

        // With a callback URL every WOPISrc carries its host. Picture URLs still carry the host the
        // user reached Nextcloud by.
        $callbackHost = $this->urlHost($this->appConfig->getValueString('richdocuments', 'wopi_callback_url'));
        // A callback URL is the address of one host
        if (str_contains($callbackHost, '*'))
        {
            $this->warnings[] = "The host \"$callbackHost\" of the wopi_callback_url setting is not a single host, so the built-in office server does not use it";
            $callbackHost = "";
        }
        if ($callbackHost !== "")
        {
            $wopiHosts = [$callbackHost];
            $nextcloudHosts[] = $callbackHost;
        }
        else if ($onlyLoopbackLeft)
            $this->warnings[] = "No trusted domain gives a single host the built-in office server can use, so it opens documents only through localhost. Add the name or address users reach Nextcloud by to trusted_domains.";

        // The font list is fetched by coolwsd itself, at the address Nextcloud reaches this app by.
        // The URL generator knows the web root only in a web request, so the next page view adds the
        // URL to a file written from occ.
        $fontConfigUrl = "";
        if (PHP_SAPI !== 'cli' && parse_url($wopiUrl, PHP_URL_SCHEME) === 'https' && $this->urlHost($wopiUrl) !== "")
        {
            // richdocuments may be in another apps directory, so the path is that of its route
            try
            {
                $route = $this->urlGenerator->linkToRoute('richdocuments.settings.getJsonFontList');
            }
            catch (\Throwable $e)
            {
                $route = "";
            }
            $port = parse_url($wopiUrl, PHP_URL_PORT);
            if ($route !== "")
                $fontConfigUrl = "https://" . parse_url($wopiUrl, PHP_URL_HOST) . ($port ? ":$port" : "") . $route;
            if (!HostFile::isFontConfigUrl($fontConfigUrl))
                $fontConfigUrl = "";
        }

        // The group host is a plain name, so a host made only of wildcards leaves a name that never
        // resolves
        $plainHosts = array_values(array_filter($wopiHosts, fn ($host) => !str_contains($host, '*')));
        $groupHost = $plainHosts[0] ?? 'richdocumentscode.invalid';
        if (str_contains($groupHost, ':'))
            $groupHost = "[$groupHost]";

        return [
            'wopiHosts' => array_map([self::class, 'pattern'], $wopiHosts),
            'wopiGroupHost' => $groupHost,
            'lokAllowHosts' => array_map([self::class, 'pattern'], array_values(array_unique($nextcloudHosts))),
            'fontConfigUrl' => $fontConfigUrl,
            'appDirectory' => dirname(__DIR__),
            'enabledPath' => $this->enabledPath(),
            'overwriteProtocol' => $this->overwriteProtocol(),
            'overwriteHost' => $this->overwriteHost(),
            'overwriteCondAddr' => $this->overwriteCondAddr(),
            'proxyPath' => $this->proxyPath($appId),
            'tmpDirectory' => $this->tmpDirectory($appId),
            'options' => $this->options($appId),
        ];
    }

    // The app's coolwsd_options setting: a JSON object of coolwsd settings, by their path in
    // coolwsd.xml. What HostFile does not accept is left out with a warning, which names the setting
    // only, as its value can be an API key.
    private function options(string $appId): array
    {
        try
        {
            $text = trim($this->appConfig->getValueString($appId, 'coolwsd_options'));
        }
        catch (\Throwable $e)
        {
            // The setting was stored with another type than string
            $text = "?";
        }
        if ($text === "")
            return [];
        $given = HostFile::optionsFromJson($text);
        if ($given === null)
        {
            $this->warnings[] = "The coolwsd_options setting is not a string that holds a JSON object, so the built-in office server ignores it";
            return [];
        }
        $options = [];
        foreach ($given as $name => $value)
        {
            if (HostFile::isValidOption($name, $value))
                $options[$name] = $value;
            else
                $this->warnings[] = "The built-in office server ignores \"$name\" in the coolwsd_options setting, because it is not a setting that can be changed there or its value does not fit";
        }
        return $options;
    }

    // The app's temp_directory setting: the directory the AppImage unpacks itself in, when it has
    // to, and coolwsd keeps its files in, for a host whose /tmp does not allow running programs. It
    // is "" for the default, and a setting that is not a writable directory is ignored with a
    // warning.
    private function tmpDirectory(string $appId): string
    {
        $directory = trim($this->appConfig->getValueString($appId, 'temp_directory'));
        if ($directory === "")
            return "";
        $directory = rtrim($directory, '/') ?: '/';
        if (!self::isUsableTmpDirectory($directory))
        {
            $this->warnings[] = "The temp_directory setting \"$directory\" is not the absolute path of a directory the web server can write to, inside open_basedir when that is set, so the built-in office server ignores it";
            return "";
        }
        return $directory;
    }

    // Whether the path is the absolute path of a directory the web server can write to. The u
    // modifier rejects a path that is not UTF-8, as JSON could not hold it.
    public static function isUsableTmpDirectory(string $directory): bool
    {
        return preg_match('/^\/[^\x00-\x1f\x7f]*\z/u', $directory) && @is_dir($directory) && @is_writable($directory);
    }

    // The overwriteprotocol setting, or "" with a warning when it is neither http nor https
    private function overwriteProtocol(): string
    {
        $protocol = strtolower(trim($this->config->getSystemValueString('overwriteprotocol')));
        if ($protocol !== "" && $protocol !== "http" && $protocol !== "https")
        {
            $this->warnings[] = "The overwriteprotocol setting \"$protocol\" is neither http nor https, so the built-in office server ignores it";
            return "";
        }
        return $protocol;
    }

    // The overwritehost setting, or "" with a warning when it would not fit in a URL
    private function overwriteHost(): string
    {
        $host = trim($this->config->getSystemValueString('overwritehost'));
        if (!preg_match('/^[!-~]*\z/', $host))
        {
            $this->warnings[] = "The overwritehost setting \"$host\" is not a host name, so the built-in office server ignores it";
            return "";
        }
        return $host;
    }

    // Nextcloud's overwritecondaddr setting, a regular expression for the client addresses that the
    // overwrite settings apply to. One that is not printable ASCII matches no address here.
    private function overwriteCondAddr(): string
    {
        $condition = $this->config->getSystemValueString('overwritecondaddr');
        if (preg_match('/^[ -~]*\z/', $condition))
            return $condition;
        $this->warnings[] = "The overwritecondaddr setting is not printable ASCII, so the built-in office server applies the overwrite settings to no client";
        return '(?!)';
    }

    // The URL path of proxy.php when the overwritewebroot setting replaces Nextcloud's web root, as
    // when a reverse proxy serves Nextcloud under a directory it strips before passing a request on.
    // The URL generator puts the web root first, and that is the overwritten one only in a request
    // the overwritecondaddr setting matches, so the rest of the path is taken and the setting put in
    // front of it here. A setting that would not fit in a URL is ignored with a warning.
    private function proxyPath(string $appId): string
    {
        $webRoot = trim($this->config->getSystemValueString('overwritewebroot'));
        if ($webRoot === "")
            return "";
        if (!preg_match('/^[!-~]*\z/', $webRoot))
        {
            $this->warnings[] = "The overwritewebroot setting \"$webRoot\" is not a URL path, so the built-in office server ignores it";
            return "";
        }
        try
        {
            $appPath = $this->urlGenerator->linkTo($appId, '');
        }
        catch (\Throwable $e)
        {
            return "";
        }
        if (\OC::$WEBROOT !== '' && str_starts_with($appPath, \OC::$WEBROOT))
            $appPath = substr($appPath, strlen(\OC::$WEBROOT));
        if (!str_starts_with($appPath, '/'))
            return "";
        // A web root of / adds nothing, as a double slash is not a path every proxy passes on
        $prefix = trim($webRoot, '/');
        if ($prefix !== '')
            $prefix = '/' . $prefix;
        return $prefix . $appPath . 'proxy.php';
    }

    // The data directory is the same for occ and the web server, while the PHP temporary directory
    // can differ between them
    private function enabledPath(): string
    {
        $dataDir = $this->config->getSystemValueString('datadirectory', \OC::$SERVERROOT . '/data');
        $instanceId = $this->config->getSystemValueString('instanceid');
        $appId = basename(dirname(__DIR__));
        return "$dataDir/appdata_$instanceId/$appId/enabled";
    }

    // The text of the app's port setting, "" when there is none, and "?" when it was stored as
    // something that is not text or a whole number
    public function portSetting(string $appId): string
    {
        try
        {
            return trim($this->appConfig->getValueString($appId, 'port'));
        }
        catch (\Throwable $e)
        {
            // The setting was stored with another type than string, of which a number is fine
            try
            {
                return (string)$this->appConfig->getValueInt($appId, 'port');
            }
            catch (\Throwable $e)
            {
                return "?";
            }
        }
    }

    // The app's port setting, or the default with a warning when it is not a port
    private function port(string $appId): int
    {
        $port = $this->portSetting($appId);
        if ($port === "")
            return HostFile::DEFAULT_PORT;
        if (HostFile::isValidPort($port))
            return (int)$port;
        $this->warnings[] = "The port setting \"$port\" is not a port from 1024 to 65535, so the built-in office server uses " . HostFile::DEFAULT_PORT;
        return HostFile::DEFAULT_PORT;
    }

    // Moves the app to the port of the port setting. A coolwsd on the port it had until now is
    // stopped when it was started for this Nextcloud server; it may also be the one of another
    // server that uses that port. While a coolwsd is starting there, which can take minutes, the app
    // stays on that port, and a later page moves it.
    private function updatePort(): void
    {
        $port = $this->port(basename(dirname(__DIR__)));
        if ($port === HostFile::port() || Coolwsd::isStarting())
            return;
        $enabledPath = $this->enabledPath();
        $oldPids = [];
        try
        {
            if (HostFile::isWrittenFor(HostFile::startedPath(), $enabledPath))
                $oldPids = Coolwsd::pids();
            if (HostFile::isWrittenFor(HostFile::path(), $enabledPath))
                HostFile::remove();
            HostFile::setPort($port);
            if ($port === HostFile::port())
                Coolwsd::stop($oldPids);
        }
        catch (\Throwable $e)
        {
            $this->logger->warning("Cannot stop the built-in office server on its earlier port: " . $e->getMessage());
        }
    }

    // What the last update found in the settings that the built-in office server cannot use
    public function warnings(): array
    {
        return $this->warnings;
    }

    public function update(): void
    {
        $this->warnings = [];
        $this->updatePort();
        $settings = $this->settings();
        if ($settings === null)
            HostFile::remove();
        else
        {
            $enabledPath = $settings['enabledPath'];
            if (!file_exists($enabledPath))
            {
                @mkdir(dirname($enabledPath), 0770, true);
                @touch($enabledPath);
                if (!is_file($enabledPath))
                    $this->logger->error("Cannot create $enabledPath, so the built-in office server stays stopped");
            }
            HostFile::write($settings);
        }
        $this->logNewWarnings();
    }

    // The warnings are logged once each time they change, so an unchanged configuration does not
    // repeat them on every page view
    private function logNewWarnings(): void
    {
        $appId = basename(dirname(__DIR__));
        $text = implode("\n", $this->warnings);
        if ($this->appConfig->getValueString($appId, 'logged_warnings') === $text)
            return;
        foreach ($this->warnings as $warning)
            $this->logger->warning($warning);
        $this->appConfig->setValueString($appId, 'logged_warnings', $text);
    }

    // Stops coolwsd as well: a disabled app gets no proxy.php request to stop it from, and a
    // removed app has no proxy.php left at all
    public function disable(): void
    {
        @unlink($this->enabledPath());
        try
        {
            // occ may have another temporary directory than the web server and not find the port
            // there, so the port of the setting counts as well
            $port = $this->port(basename(dirname(__DIR__)));
            if ($port === HostFile::port())
                Coolwsd::stop();
            else
            {
                Coolwsd::stop(Coolwsd::findPids($port));
                if (HostFile::isWrittenFor(HostFile::startedPath(), $this->enabledPath()))
                    Coolwsd::stop();
            }
        }
        catch (\Throwable $e)
        {
            // Such as posix_kill among the disabled functions, which the proxy reports in its turn
            $this->logger->warning("Cannot stop the built-in office server: " . $e->getMessage());
        }
    }
}
