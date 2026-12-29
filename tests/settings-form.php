<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/settings-form.php
 * Requires PHP 8. Checks what the form of the admin settings page stores as the coolwsd_options
 * setting for the fields that were sent, and what it refuses.
 */

require dirname(__DIR__) . '/lib/HostFile.php';
require dirname(__DIR__) . '/lib/Settings/Form.php';

use OCA\RichDocumentsCODE\HostFile;
use OCA\RichDocumentsCODE\Settings\Form;

// The box that is checked when nothing is set
$default = ['languagetool.ssl_verification'];
// name, stored setting, text fields, checked boxes, secrets to delete, expected setting, refused fields
$cases = [
    ['nothing set, nothing sent', '', [], $default, [], '', []],
    ['a server, a key, a level and a limit',
        '', ['languagetool.base_url' => ' https://lt.example.com/v2 ', 'languagetool.api_key' => 'k=1', 'logging.level' => 'error', 'per_document.idle_timeout_secs' => '0600'],
        ['languagetool.enabled', 'languagetool.ssl_verification'], [],
        '{"languagetool.enabled":true,"languagetool.base_url":"https://lt.example.com/v2","languagetool.api_key":"k=1","logging.level":"error","per_document.idle_timeout_secs":600}', []],
    ['a box with the value coolwsd uses anyway is not stored',
        '{"languagetool.enabled":false,"languagetool.ssl_verification":true}', [], $default, [], '', []],
    ['the certificate check switched off',
        '', [], [], [], '{"languagetool.ssl_verification":false}', []],
    ['an empty secret keeps the stored one',
        '{"deepl.auth_key":"abc:fx","deepl.enabled":true}', ['deepl.auth_key' => ''], ['deepl.enabled', 'languagetool.ssl_verification'], [],
        '{"deepl.auth_key":"abc:fx","deepl.enabled":true}', []],
    ['a new secret replaces the stored one',
        '{"deepl.auth_key":"abc:fx"}', ['deepl.auth_key' => 'new'], $default, [], '{"deepl.auth_key":"new"}', []],
    ['a secret is deleted',
        '{"deepl.auth_key":"abc:fx","languagetool.api_key":"k"}', [], $default, ['deepl.auth_key'], '{"languagetool.api_key":"k"}', []],
    ['an emptied field is deleted',
        '{"logging.level":"trace","languagetool.user_name":"me"}', ['logging.level' => '', 'languagetool.user_name' => ' '], $default, [], '', []],
    ['values that do not fit keep what was stored',
        '{"languagetool.base_url":"https://old.example.com","logging.level":"error"}',
        ['languagetool.base_url' => 'http://lt.example.com', 'logging.level' => 'loud', 'deepl.auth_key' => 'two words', 'per_document.limit_load_secs' => '-1', 'languagetool.user_name' => 'a$b'],
        $default, [],
        '{"languagetool.base_url":"https://old.example.com","logging.level":"error"}',
        ['languagetool.base_url', 'languagetool.user_name', 'deepl.auth_key', 'logging.level', 'per_document.limit_load_secs']],
    ['a field that is not text counts as empty',
        '{"logging.level":"error"}', ['logging.level' => ['trace'], 'deepl.api_url' => ['x' => 'y']], $default, [], '', []],
    ['names that are no fields of the form are left out',
        '', ['net.listen' => 'any', 'storage.filesystem[@allow]' => 'true'], array_merge($default, ['net.post_allow[@allow]']), ['net.listen'], '', []],
    ['stored settings that do not fit are dropped',
        '{"net.listen":"any","logging.level":"loud","user_interface.mode":"compact"}', ['user_interface.mode' => 'compact'], $default, [],
        '{"user_interface.mode":"compact"}', []],
    ['a stored setting that is not a JSON object', '["logging.level"]', ['logging.level' => 'debug'], $default, [], '{"logging.level":"debug"}', []],
];

$failures = 0;
foreach ($cases as [$name, $storedJson, $values, $checked, $deleted, $expectedJson, $expectedRefused]) {
    [$options, $refused] = Form::options(HostFile::optionsFromJson($storedJson) ?? [], $values, $checked, $deleted);
    $json = Form::json($options);
    // What is stored has to be a setting that the host settings take as it is
    $takenBack = $json === '' ? [] : HostFile::optionsFromJson($json);
    $valid = $takenBack === $options && array_filter($options, fn ($value, $option) => !HostFile::isValidOption($option, $value), ARRAY_FILTER_USE_BOTH) === [];
    sort($refused);
    sort($expectedRefused);
    $passed = $json === $expectedJson && $refused === $expectedRefused && $valid;
    if (!$passed) {
        $failures++;
    }
    printf("%s: %s\n", $passed ? 'PASS' : 'FAIL', $name);
    if (!$passed) {
        echo "  stored $json, refused " . json_encode($refused) . "\n";
    }
}
exit($failures === 0 ? 0 : 1);
