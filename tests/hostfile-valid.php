<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/hostfile-valid.php
 * Requires PHP 8. Checks which values HostFile::isValid accepts in the host settings.
 */

require dirname(__DIR__) . '/lib/HostFile.php';

$base = [
    'wopiHosts' => ['localhost'],
    'wopiGroupHost' => 'localhost',
    'lokAllowHosts' => [],
    'fontConfigUrl' => '',
    'enabledPath' => '/var/www/data/enabled',
];

// name, tmpDirectory (null to leave the key out), whether the settings are valid
$cases = [
    ['settings of an earlier release', null, true],
    ['no directory', '', true],
    ['absolute path', '/srv/office', true],
    ['path with a space and UTF-8', '/srv/irodai munkák', true],
    ['relative path', 'srv/office', false],
    ['control character', "/srv/office\n", false],
    ['DEL character', "/srv/office\x7f", false],
    ['path that is not UTF-8', "/srv/latin1-\xe9", false],
    ['array', ['/srv/office'], false],
];
// name, options, whether the settings are valid
$optionCases = [
    ['no options', [], true],
    ['LanguageTool server', ['languagetool.enabled' => 'true', 'languagetool.base_url' => 'https://lt.example.com/v2'], true],
    ['API key with an equals sign', ['deepl.auth_key' => 'abc=:fx'], true],
    ['number', ['per_document.idle_timeout_secs' => '600'], true],
    ['number that is not text', ['per_document.idle_timeout_secs' => 600], false],
    ['number with a unit', ['per_document.idle_timeout_secs' => '10m'], false],
    ['flag that is not true or false', ['languagetool.enabled' => 'yes'], false],
    ['value with a final newline', ['languagetool.enabled' => "true\n"], false],
    ['value with a space', ['languagetool.api_key' => 'a b'], false],
    ['value with a dollar sign', ['languagetool.api_key' => 'a$b'], false],
    ['URL with a dollar sign', ['deepl.api_url' => 'https://deepl.example.com/${v}/translate'], false],
    ['value with other punctuation', ['languagetool.api_key' => '!"#%&\'()*+,-./:;<=>?@[\\]^_`{|}~'], true],
    ['http URL', ['languagetool.base_url' => 'http://lt.example.com/v2'], false],
    ['unknown log level', ['logging.level' => 'loud'], false],
    ['WOPI host', ['storage.wopi.alias_groups[@mode]' => 'first'], false],
    ['local files', ['storage.filesystem[@allow]' => 'true'], false],
    ['network', ['net.listen' => 'any'], false],
    ['name that holds a second setting', ["logging.level=trace --o:net.listen" => 'any'], false],
    ['list', ['languagetool.enabled'], false],
    ['text', 'languagetool.enabled=true', false],
];
$settingsCases = [];
foreach ($cases as [$name, $directory, $expected]) {
    $settingsCases[] = [$name, $directory === null ? [] : ['tmpDirectory' => $directory], $expected];
}
foreach ($optionCases as [$name, $options, $expected]) {
    $settingsCases[] = ["options: $name", ['options' => $options], $expected];
}
// name, the settings that differ, whether the settings are valid
$host = 'cloud\\.example\\.com';
array_push($settingsCases,
    ['hosts: two patterns', ['wopiHosts' => [$host, '[-.a-zA-Z0-9]*\\.example\\.org'], 'lokAllowHosts' => [$host]], true],
    ['hosts: no WOPI host', ['wopiHosts' => []], false],
    ['hosts: WOPI hosts with a name as the key', ['wopiHosts' => ['first' => $host]], false],
    ['hosts: WOPI hosts numbered from 1', ['wopiHosts' => [1 => $host]], false],
    ['hosts: data hosts with a name as the key', ['lokAllowHosts' => ['first' => $host]], false],
    ['hosts: pattern with a final newline', ['wopiHosts' => ["$host\n"]], false],
    ['hosts: pattern with a space', ['wopiHosts' => ["$host x"]], false],
    ['hosts: group host with a final newline', ['wopiGroupHost' => "cloud.example.com\n"], false],
    ['font list: https URL', ['fontConfigUrl' => 'https://cloud.example.com:8443/index.php/apps/richdocuments/settings/fonts.json'], true],
    ['font list: http URL', ['fontConfigUrl' => 'http://cloud.example.com/fonts.json'], false],
    ['font list: URL with a space', ['fontConfigUrl' => 'https://cloud.example.com/fonts .json'], false],
    ['font list: URL with a dollar sign', ['fontConfigUrl' => 'https://cloud.example.com/${v}/fonts.json'], false],
    ['font list: URL with a final newline', ['fontConfigUrl' => "https://cloud.example.com/fonts.json\n"], false],
    ['font list: not text', ['fontConfigUrl' => ['https://cloud.example.com/fonts.json']], false],
    ['overwrite condition: regular expression', ['overwriteCondAddr' => '^(10\\.0\\.0\\.[0-9]+|192\\.168\\.1\\.1)$'], true],
    ['overwrite condition: with a space', ['overwriteCondAddr' => '^10\\. |^172\\.'], true],
    ['overwrite condition: with a control character', ['overwriteCondAddr' => "^10\\.\x00"], false],
    ['overwrite condition: not ASCII', ['overwriteCondAddr' => "^10\\.\xc3\xa9"], false],
    ['overwrite condition: not text', ['overwriteCondAddr' => ['^10\\.']], false],
);
$failures = 0;
foreach ($settingsCases as [$name, $values, $expected]) {
    $settings = $values + $base;
    $valid = \OCA\RichDocumentsCODE\HostFile::isValid($settings);
    // A valid settings file has to survive the JSON round trip
    $roundTrip = !$valid || json_decode(json_encode($settings, JSON_UNESCAPED_SLASHES), true) === $settings;
    $passed = $valid === $expected && $roundTrip;
    if (!$passed) {
        $failures++;
    }
    printf("%s: %s (expected %s)\n", $passed ? 'PASS' : 'FAIL', $name, $expected ? 'valid' : 'invalid');
}
exit($failures === 0 ? 0 : 1);
