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

// The coolwsd settings that come from Nextcloud's configuration, kept as JSON in a directory of
// the PHP temporary directory that only the web server user can read or write:
//   wopiHosts          regular expressions for the hosts coolwsd accepts as a WOPI host
//   wopiGroupHost      the name coolwsd treats as the canonical one of them: a host name, or an
//                      IPv6 address in brackets
//   lokAllowHosts      regular expressions for the hosts documents may fetch data from
//   fontConfigUrl      the URL of richdocuments' font list, or "" for none
//   appDirectory       the directory of the app that wrote the settings
//   enabledPath        a file in the app's data directory that exists while the app is enabled
//   overwriteProtocol  "http" or "https", Nextcloud's overwriteprotocol setting, or "" when unset
//   overwriteHost      the host, with its port when it has one, the overwritehost setting, or ""
//                      when unset
//   overwriteCondAddr  a regular expression the client address has to match for the overwrite
//                      settings to apply, the overwritecondaddr setting, or "" when unset
//   proxyPath          the URL path of proxy.php under the overwritewebroot setting, or "" when
//                      that is unset
//   tmpDirectory       the directory for the AppImage and coolwsd's files, the app's
//                      temp_directory setting, or "" for the default
//   options            more coolwsd settings, by their path in coolwsd.xml, from the app's
//                      coolwsd_options setting; only those in OPTIONS, with their values as text
// The overwrite settings are for a reverse proxy that changes the protocol, host or path on the
// way. The class uses plain PHP only, so it works without Nextcloud loaded.
class HostFile
{
    private const FLAG = '/^(true|false)\z/';
    private const NUMBER = '/^[0-9]{1,9}\z/';
    // Printable ASCII without the dollar sign, as coolwsd reads ${name} in a value as the name of
    // another setting, and the value is meant as it is written
    private const TEXT = '/^[!-#%-~]*\z/';
    private const HTTPS_URL = '/^https:\/\/[!-#%-~]+\z/';

    // The coolwsd settings an admin may change in the coolwsd_options setting, each with a regular
    // expression for its values. The hosts, the network and the containment of documents are not
    // among them, because this app sets those itself.
    private const OPTIONS = [
        'languagetool.enabled' => self::FLAG,
        'languagetool.base_url' => self::HTTPS_URL,
        'languagetool.user_name' => self::TEXT,
        'languagetool.api_key' => self::TEXT,
        'languagetool.ssl_verification' => self::FLAG,
        'languagetool.allow_user_settings' => self::FLAG,
        'deepl.enabled' => self::FLAG,
        'deepl.api_url' => self::HTTPS_URL,
        'deepl.auth_key' => self::TEXT,
        'deepl.allow_user_settings' => self::FLAG,
        'logging.level' =>
            '/^(none|fatal|critical|error|warning|notice|information|debug|trace)\z/',
        'user_interface.mode' => '/^(default|compact|tabbed)\z/',
        'per_document.idle_timeout_secs' => self::NUMBER,
        'per_document.idlesave_duration_secs' => self::NUMBER,
        'per_document.autosave_duration_secs' => self::NUMBER,
        'per_document.limit_load_secs' => self::NUMBER,
        'per_document.limit_convert_secs' => self::NUMBER,
        'per_document.limit_virt_mem_mb' => self::NUMBER,
        'per_document.limit_file_size_mb' => self::NUMBER,
    ];

    // PHP's temporary directory, which holds the settings directory and held the pid file once
    public static function tmpDirectory(): string
    {
        return ini_get('upload_tmp_dir') ?: sys_get_temp_dir();
    }

    public const DEFAULT_PORT = 9983;
    private static ?int $port = null;

    private static function baseDirectory(): string
    {
        return self::tmpDirectory() . "/richdocumentscode-" . posix_geteuid();
    }

    // Each port has a directory of its own, so that the apps of several Nextcloud servers that run
    // as one user do not share it
    public static function directory(): string
    {
        $port = self::port();
        return self::baseDirectory() . ($port === self::DEFAULT_PORT ? "" : "-$port");
    }

    // Holds the port when it is not the default one. The name comes from the path of this app, which
    // is what tells the apps of several Nextcloud servers apart without Nextcloud loaded.
    private static function portPath(): string
    {
        return self::baseDirectory() . '/port-' . substr(hash('sha256', dirname(__DIR__)), 0, 16);
    }

    // A web server user cannot listen on the ports below 1024
    public static function isValidPort(string $port): bool
    {
        return preg_match('/^[1-9][0-9]{3,4}\z/', $port) === 1 && (int)$port >= 1024 && (int)$port <= 65535;
    }

    // The port coolwsd listens on. It is read once, so a request that takes long keeps to it.
    public static function port(): int
    {
        return self::$port ??= self::readPort();
    }

    private static function readPort(): int
    {
        $path = self::portPath();
        if (!self::isOwnedPlain(self::baseDirectory(), true) || !self::isOwnedPlain($path, false))
            return self::DEFAULT_PORT;
        $port = (string)@file_get_contents($path);
        return self::isValidPort($port) ? (int)$port : self::DEFAULT_PORT;
    }

    public static function setPort(int $port): void
    {
        if ($port !== self::DEFAULT_PORT)
            self::writeText(self::portPath(), (string)$port);
        else if (self::isOwnedPlain(self::portPath(), false))
            @unlink(self::portPath());
        self::$port = null;
    }

    public static function path(): string
    {
        return self::directory() . '/coolwsd-hosts.json';
    }

    // The path of the copy of the settings coolwsd was last started with
    public static function startedPath(): string
    {
        return self::directory() . '/coolwsd-hosts-started.json';
    }

    // A directory or file in the temporary directory is used only when this user owns it and it is
    // not a symbolic link, because other users can create names there first
    public static function isOwnedPlain(string $path, bool $directory): bool
    {
        $stat = @lstat($path);
        if ($stat === false || $stat['uid'] !== posix_geteuid())
            return false;
        $type = $stat['mode'] & 0170000;
        return $type === ($directory ? 0040000 : 0100000);
    }

    private static function ensureDirectory(string $dir): bool
    {
        if (!file_exists($dir) && !is_link($dir))
            @mkdir($dir, 0700);
        if (!self::isOwnedPlain($dir, true))
        {
            error_log("richdocumentscode: $dir is not a directory owned by this user, not using it");
            return false;
        }
        // mkdir applies the umask, and an older directory may have wider permissions
        clearstatcache(true, $dir);
        if ((fileperms($dir) & 0777) !== 0700)
            @chmod($dir, 0700);
        return true;
    }

    // Whether the directory is this user's, or not created yet
    public static function isDirectoryUsable(): bool
    {
        $dir = self::directory();
        return (!file_exists($dir) && !is_link($dir)) || self::isOwnedPlain($dir, true);
    }

    // The names of the coolwsd settings that the coolwsd_options setting may change
    public static function optionNames(): array
    {
        return array_keys(self::OPTIONS);
    }

    // The coolwsd settings in the text of the coolwsd_options setting, by name, or null when the
    // text is not a JSON object. true, false and a whole number become the text coolwsd reads them
    // as, and every other value is left as it is.
    public static function optionsFromJson(string $text): ?array
    {
        $given = json_decode($text);
        if (!is_object($given))
            return null;
        $options = [];
        foreach (get_object_vars($given) as $name => $value)
        {
            if (is_bool($value))
                $value = $value ? 'true' : 'false';
            else if (is_int($value))
                $value = (string)$value;
            $options[$name] = $value;
        }
        return $options;
    }

    // Whether the name is one of OPTIONS and the value is text that fits it
    public static function isValidOption($name, $value): bool
    {
        return is_string($value) && isset(self::OPTIONS[$name]) && preg_match(self::OPTIONS[$name], $value) === 1;
    }

    // Whether the text is the URL of a font list for coolwsd, or "" for none
    public static function isFontConfigUrl($url): bool
    {
        return is_string($url) && ($url === "" || preg_match(self::HTTPS_URL, $url) === 1);
    }

    public static function isValid($settings): bool
    {
        if (!is_array($settings) || !self::isFontConfigUrl($settings['fontConfigUrl'] ?? null))
            return false;
        foreach (['wopiHosts', 'lokAllowHosts'] as $key)
        {
            // A list, whose items are numbered from 0
            if (!is_array($settings[$key] ?? null) || array_values($settings[$key]) !== $settings[$key])
                return false;
            foreach ($settings[$key] as $pattern)
                if (!is_string($pattern) || !preg_match('/^[-a-zA-Z0-9.:_\\\\\[\]*]+\z/', $pattern))
                    return false;
        }
        if (!is_array($settings['options'] ?? []))
            return false;
        foreach ($settings['options'] ?? [] as $name => $value)
            if (!self::isValidOption($name, $value))
                return false;
        // The overwrite settings go into a header, so they are printable ASCII without spaces, and
        // \z rather than $ leaves no room for a final newline. The condition is a regular
        // expression, which may have spaces.
        foreach (['overwriteProtocol', 'overwriteHost', 'overwriteCondAddr', 'proxyPath'] as $key)
            if (!is_string($settings[$key] ?? ""))
                return false;
        return $settings['wopiHosts'] !== []
            && is_string($settings['appDirectory'] ?? "")
            && is_string($settings['enabledPath'] ?? null) && str_starts_with($settings['enabledPath'], '/')
            && preg_match('/^([-a-zA-Z0-9._]+|\[[0-9a-fA-F:.]+\])\z/', $settings['wopiGroupHost'] ?? '')
            && preg_match('/^[ -~]*\z/', $settings['overwriteCondAddr'] ?? "")
            && in_array($settings['overwriteProtocol'] ?? "", ["", "http", "https"], true)
            && preg_match('/^[!-~]*\z/', $settings['overwriteHost'] ?? "")
            && preg_match('/^(\/[!-~]*)?\z/', $settings['proxyPath'] ?? "")
            && is_string($settings['tmpDirectory'] ?? "")
            && preg_match('/^(\/[^\x00-\x1f\x7f]*)?\z/u', $settings['tmpDirectory'] ?? "");
    }

    // The file's text, or "" when it is missing, not this user's, or does not hold valid settings
    public static function readText(string $path): string
    {
        if (!self::isOwnedPlain(dirname($path), true) || !self::isOwnedPlain($path, false))
            return "";
        $text = @file_get_contents($path);
        if ($text === false || !self::isValid(json_decode($text, true)))
            return "";
        return $text;
    }

    // Only the web server user can write to the data directory, so any regular file there will do
    private static function isEnabled(string $text): bool
    {
        $stat = @lstat(json_decode($text, true)['enabledPath']);
        return $stat !== false && ($stat['mode'] & 0170000) === 0100000;
    }

    // The settings coolwsd runs with now, or "" when there are none or the app is disabled
    public static function readCurrent(): string
    {
        $text = self::readText(self::path());
        return $text !== "" && self::isEnabled($text) ? $text : "";
    }

    // Whether the app was disabled, judged by the current settings or else those coolwsd started with
    public static function isDisabled(): bool
    {
        $text = self::readText(self::path()) ?: self::readText(self::startedPath());
        return $text !== "" && !self::isEnabled($text);
    }

    // Whether there are host settings, the current ones or else those coolwsd started with, and this
    // app wrote them. After the temporary directory was emptied the port is the default one again
    // until Nextcloud writes it, and the settings there can be those of another Nextcloud server.
    public static function hasOwnSettings(): bool
    {
        $text = self::readCurrent() ?: self::readText(self::startedPath());
        $directory = dirname(__DIR__);
        return $text !== "" && (json_decode($text, true)['appDirectory'] ?? $directory) === $directory;
    }

    // Whether the settings in the file, the current ones or those coolwsd started with, were written
    // for the Nextcloud server that has this enabledPath
    public static function isWrittenFor(string $path, string $enabledPath): bool
    {
        $text = self::readText($path);
        return $text !== "" && json_decode($text, true)['enabledPath'] === $enabledPath;
    }

    // The file is replaced in one rename, so a reader sees either the old settings or the new ones
    public static function writeText(string $path, string $text): void
    {
        if (!self::ensureDirectory(dirname($path)))
            return;
        if (self::isOwnedPlain($path, false) && @file_get_contents($path) === $text)
            return;
        $tmpPath = $path . '.' . getmypid();
        if (@file_put_contents($tmpPath, $text) !== false)
            @rename($tmpPath, $path);
    }

    public static function write(array $settings): void
    {
        $text = self::isValid($settings) ? json_encode($settings, JSON_UNESCAPED_SLASHES) : false;
        if ($text !== false)
            self::writeText(self::path(), $text);
    }

    public static function remove(): void
    {
        if (self::isOwnedPlain(self::path(), false))
            @unlink(self::path());
    }
}
