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
    private const TEXT = '/^[!-~]*\z/';
    private const HTTPS_URL = '/^https:\/\/[!-~]+\z/';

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

    public static function directory(): string
    {
        return self::tmpDirectory() . "/richdocumentscode-" . posix_geteuid();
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
    private static function isOwnedPlain(string $path, bool $directory): bool
    {
        $stat = @lstat($path);
        if ($stat === false || $stat['uid'] !== posix_geteuid())
            return false;
        $type = $stat['mode'] & 0170000;
        return $type === ($directory ? 0040000 : 0100000);
    }

    private static function ensureDirectory(): bool
    {
        $dir = self::directory();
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

    // Whether the name is one of OPTIONS and the value is text that fits it
    public static function isValidOption($name, $value): bool
    {
        return is_string($value) && isset(self::OPTIONS[$name]) && preg_match(self::OPTIONS[$name], $value) === 1;
    }

    public static function isValid($settings): bool
    {
        if (!is_array($settings) || !is_string($settings['fontConfigUrl'] ?? null))
            return false;
        foreach (['wopiHosts', 'lokAllowHosts'] as $key)
        {
            if (!is_array($settings[$key] ?? null))
                return false;
            foreach ($settings[$key] as $pattern)
                if (!is_string($pattern) || !preg_match('/^[-a-zA-Z0-9.:_\\\\\[\]*]+$/', $pattern))
                    return false;
        }
        if (!is_array($settings['options'] ?? []))
            return false;
        foreach ($settings['options'] ?? [] as $name => $value)
            if (!self::isValidOption($name, $value))
                return false;
        // The overwrite settings go into a header, so they are printable ASCII without spaces, and
        // \z rather than $ leaves no room for a final newline
        foreach (['overwriteProtocol', 'overwriteHost', 'overwriteCondAddr', 'proxyPath'] as $key)
            if (!is_string($settings[$key] ?? ""))
                return false;
        return $settings['wopiHosts'] !== []
            && is_string($settings['enabledPath'] ?? null) && str_starts_with($settings['enabledPath'], '/')
            && preg_match('/^([-a-zA-Z0-9._]+|\[[0-9a-fA-F:.]+\])$/', $settings['wopiGroupHost'] ?? '')
            && in_array($settings['overwriteProtocol'] ?? "", ["", "http", "https"], true)
            && preg_match('/^[!-~]*\z/', $settings['overwriteHost'] ?? "")
            && preg_match('/^(\/[!-~]*)?\z/', $settings['proxyPath'] ?? "")
            && is_string($settings['tmpDirectory'] ?? "")
            && preg_match('/^(\/[^\x00-\x1f\x7f]*)?\z/u', $settings['tmpDirectory'] ?? "");
    }

    // The file's text, or "" when it is missing, not this user's, or does not hold valid settings
    public static function readText(string $path): string
    {
        if (!self::isOwnedPlain(self::directory(), true) || !self::isOwnedPlain($path, false))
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

    // The file is replaced in one rename, so a reader sees either the old settings or the new ones
    public static function writeText(string $path, string $text): void
    {
        if (!self::ensureDirectory())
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
