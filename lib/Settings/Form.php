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

namespace OCA\RichDocumentsCODE\Settings;

use OCA\RichDocumentsCODE\HostFile;

// The coolwsd settings of the form on the admin settings page, which become the app's
// coolwsd_options setting. The class uses plain PHP only.
class Form
{
    // The settings that are on or off, each with the value coolwsd uses when none is set
    public const FLAGS = [
        'languagetool.enabled' => false,
        'languagetool.ssl_verification' => true,
        'languagetool.allow_user_settings' => false,
        'deepl.enabled' => false,
        'deepl.allow_user_settings' => false,
    ];

    // The settings whose stored value the page does not show
    public const SECRETS = ['languagetool.api_key', 'deepl.auth_key'];

    // The options to store after the form was sent, and the names of the fields whose value does
    // not fit, which keep what was stored. $stored are the options stored so far, $values the text
    // of the fields by name, $checked the names of the checked boxes and $deleted the names of the
    // secrets to delete. A flag with the value coolwsd uses anyway and a field left empty are not
    // stored, except that an empty secret keeps what was stored.
    public static function options(array $stored, array $values, array $checked, array $deleted): array
    {
        $options = array_filter($stored, fn ($value, $name) => HostFile::isValidOption($name, $value), ARRAY_FILTER_USE_BOTH);
        $refused = [];
        foreach (HostFile::optionNames() as $name)
        {
            if (isset(self::FLAGS[$name]))
            {
                $on = in_array($name, $checked, true);
                if ($on === self::FLAGS[$name])
                    unset($options[$name]);
                else
                    $options[$name] = $on ? 'true' : 'false';
                continue;
            }
            $value = $values[$name] ?? "";
            $value = is_string($value) ? trim($value) : "";
            if ($value === "")
            {
                if (!in_array($name, self::SECRETS, true) || in_array($name, $deleted, true))
                    unset($options[$name]);
            }
            else if (HostFile::isValidOption($name, $value))
                // A number is stored without leading zeros
                $options[$name] = self::isNumber($name) ? (string)(int)$value : $value;
            else
                $refused[] = $name;
        }
        return [$options, $refused];
    }

    private static function isNumber(string $name): bool
    {
        return str_starts_with($name, 'per_document.');
    }

    // The text of the coolwsd_options setting for the options, with flags as true or false and
    // numbers as numbers, or "" for no options
    public static function json(array $options): string
    {
        if ($options === [])
            return "";
        foreach ($options as $name => $value)
        {
            if (isset(self::FLAGS[$name]))
                $options[$name] = $value === 'true';
            else if (self::isNumber($name))
                $options[$name] = (int)$value;
        }
        return json_encode($options, JSON_UNESCAPED_SLASHES);
    }
}
