<?php
/*
 * Licensed under the Apache License, Version 2.0.
 * Run with: php tests/hostfile-valid.php
 * Requires PHP 8. Checks which tmpDirectory and options values HostFile::isValid accepts in the
 * host settings.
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
