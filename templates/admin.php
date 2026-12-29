<?php
/*
 * Copyright (C) 2020 Collabora Productivity, Ltd.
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
/** @var $l \OCP\IL10N */
/** @var $_ array */
?>

<div id="CODE-settings" class="section">
    <h2>Collabora Online - Built-in CODE Server</h2>
    <?php if ($_['appArch'] === 'x86_64' && php_uname('m') === 'aarch64'): ?>
        <div id="richdocumentscode-arm64-needed">
            <p><?php p($l->t('Your system is ARM64, but you have installed the x86_64 version of the app. Please remove this and')); ?>
                <u><a href="<?php echo($_['appInstallUrl']) ?>">
                    <?php p($l->t('install the correct version from the Nextcloud App Store.')); ?>
                    </a>
                </u>
            </p>
        </div>
    <?php elseif ($_['appArch'] === 'aarch64' && php_uname('m') === 'x86_64'): ?>
        <div id="richdocumentscode-arm64-needed">
            <p><?php p($l->t('Your system is x86_64, but you have installed the ARM64 version of the app. Please remove this and')); ?>
                <u><a href="<?php echo($_['appInstallUrl']) ?>">
                    <?php p($l->t('install the correct version from the Nextcloud App Store.')); ?>
                    </a>
                </u>
            </p>
        </div>
    <?php elseif ($_['richdocumentsEnabled'] === 'yes'): ?>
        <div id="richdocuments-Enabled">
            <p><?php p($l->t('You have the Collabora Online app enabled. For further information and configuration, please check:')); ?>
                <u><a href="<?php
                    echo($_['richdocumentsAdminURL']);
                    ?>">
                        <?php p($l->t('Administration settings > Nextcloud Office')); ?>
                    </a>
                </u>
            </p>
        </div>
    <?php elseif ($_['richdocumentsEnabled'] === 'no'): ?>
        <div id="richdocuments-NotEnabled">
            <p>
                <?php p($l->t('The Built-in CODE Server is designed to work with the Nextcloud Office app.')); ?>
                <u>
                    <a href="<?php echo($_['richdocumentsURL']) ?>">
                        <?php p($l->t('Install it from the Nextcloud App Store.')); ?>
                    </a>
                </u>
            </p>
        </div>
    <?php else: ?>
        <div id="richdocuments-EnabledCheckFailed">
            <p><?php p($l->t('An error occurred while trying to check your Collabora Online app installation. You may report this error
                with the tag: <em>richdocuments-EnabledCheckFailed</em>')); ?></p>
        </div>
    <?php endif; ?>

    <?php if (php_uname('m') === $_['appArch']):
        $refused = function (string $name) use ($_, $l) {
            if (in_array($name, $_['refused'], true)): ?>
                <span class="CODE-settings-refused"><?php p($l->t('The value you gave was not saved, because it does not fit here. The field shows what is stored.')); ?></span>
            <?php endif;
        };
        $id = fn (string $name) => 'CODE-settings-' . str_replace('.', '-', $name);
        // A text field of the form for a coolwsd setting
        $field = function (string $name, string $label, string $hint = '', string $placeholder = '', string $type = 'text') use ($_, $id, $refused) { ?>
            <p class="CODE-settings-field">
                <label for="<?php p($id($name)); ?>"><?php p($label); ?></label>
                <input type="<?php p($type); ?>" id="<?php p($id($name)); ?>" name="options[<?php p($name); ?>]"
                    value="<?php p($_['options'][$name] ?? ''); ?>" placeholder="<?php p($placeholder); ?>"
                    <?php if ($type === 'number'): ?>min="0" max="999999999" step="1"<?php endif; ?>
                    <?php if ($hint !== ''): ?>aria-describedby="<?php p($id($name)); ?>-hint"<?php endif; ?>>
                <?php if ($hint !== ''): ?><em id="<?php p($id($name)); ?>-hint"><?php p($hint); ?></em><?php endif; ?>
                <?php $refused($name); ?>
            </p>
        <?php };
        // A field for a secret, which shows only whether one is stored
        $secret = function (string $name, string $label) use ($_, $l, $id, $refused) {
            $stored = in_array($name, $_['storedSecrets'], true); ?>
            <p class="CODE-settings-field">
                <label for="<?php p($id($name)); ?>"><?php p($label); ?></label>
                <input type="password" id="<?php p($id($name)); ?>" name="options[<?php p($name); ?>]" value="" autocomplete="new-password"
                    placeholder="<?php p($stored ? $l->t('Stored. Leave empty to keep it.') : ''); ?>">
                <?php $refused($name); ?>
            </p>
            <?php if ($stored): ?>
                <p class="CODE-settings-flag">
                    <input type="checkbox" class="checkbox" id="<?php p($id($name)); ?>-delete" name="delete[<?php p($name); ?>]" value="1">
                    <label for="<?php p($id($name)); ?>-delete"><?php p($l->t('Delete the stored value')); ?></label>
                </p>
            <?php endif;
        };
        // A check box for a coolwsd setting that is on or off
        $flag = function (string $name, string $label, string $hint = '') use ($_, $id) { ?>
            <p class="CODE-settings-flag">
                <input type="checkbox" class="checkbox" id="<?php p($id($name)); ?>" name="flags[<?php p($name); ?>]" value="1"
                    <?php if ($_['flags'][$name]): ?>checked<?php endif; ?>
                    <?php if ($hint !== ''): ?>aria-describedby="<?php p($id($name)); ?>-hint"<?php endif; ?>>
                <label for="<?php p($id($name)); ?>"><?php p($label); ?></label>
                <?php if ($hint !== ''): ?><em id="<?php p($id($name)); ?>-hint"><?php p($hint); ?></em><?php endif; ?>
            </p>
        <?php };
        // A choice of one of the values of a coolwsd setting, or of none
        $choice = function (string $name, string $label, array $values) use ($_, $l, $id, $refused) { ?>
            <p class="CODE-settings-field">
                <label for="<?php p($id($name)); ?>"><?php p($label); ?></label>
                <select id="<?php p($id($name)); ?>" name="options[<?php p($name); ?>]">
                    <option value=""><?php p($l->t('Not set')); ?></option>
                    <?php foreach ($values as $value): ?>
                        <option value="<?php p($value); ?>" <?php if (($_['options'][$name] ?? '') === $value): ?>selected<?php endif; ?>><?php p($value); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php $refused($name); ?>
            </p>
        <?php };
    ?>
    <form id="CODE-settings-form" method="post" action="<?php p($_['saveUrl']); ?>">
        <input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">

        <?php if ($_['saved'] && $_['refused'] === []): ?>
            <p class="CODE-settings-saved" role="status"><?php p($l->t('The settings are saved. The Built-in CODE Server restarts with them when it is used next, which closes the documents that are open.')); ?></p>
        <?php elseif ($_['saved']): ?>
            <p class="CODE-settings-refused" role="alert"><?php p($l->t('Some values were not saved. They are marked below.')); ?></p>
        <?php endif; ?>
        <?php if ($_['warnings'] !== []): ?>
            <div class="CODE-settings-warnings">
                <p><?php p($l->t('The Built-in CODE Server cannot use some of the settings:')); ?></p>
                <ul>
                    <?php foreach ($_['warnings'] as $warning): ?>
                        <li><?php p($warning); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <h3><?php p($l->t('Server')); ?></h3>
        <p class="CODE-settings-field">
            <label for="CODE-settings-port"><?php p($l->t('Port')); ?></label>
            <input type="number" id="CODE-settings-port" name="port" min="1024" max="65535" step="1"
                value="<?php p($_['port']); ?>" placeholder="<?php p((string)$_['defaultPort']); ?>" aria-describedby="CODE-settings-port-hint">
            <em id="CODE-settings-port-hint"><?php p($l->t('The Built-in CODE Server listens on this port of the local network interface. Choose a port from 1024 to 65535 that no other program uses.')); ?></em>
            <?php $refused('port'); ?>
        </p>
        <p class="CODE-settings-field">
            <label for="CODE-settings-temp_directory"><?php p($l->t('Temporary directory')); ?></label>
            <input type="text" id="CODE-settings-temp_directory" name="temp_directory" value="<?php p($_['tmpDirectory']); ?>" placeholder="/tmp" aria-describedby="CODE-settings-temp_directory-hint">
            <em id="CODE-settings-temp_directory-hint"><?php p($l->t('The Built-in CODE Server keeps its files in a directory of its own there. The web server has to be able to write to it and to run programs from it.')); ?></em>
            <?php $refused('temp_directory'); ?>
        </p>

        <h3><?php p($l->t('Grammar checking with LanguageTool')); ?></h3>
        <?php
        $flag('languagetool.enabled', $l->t('Check spelling and grammar with a LanguageTool server'), $l->t('The server gets the text of the documents.'));
        $field('languagetool.base_url', $l->t('Address of the server'), $l->t('It has to start with https://'), 'https://languagetool.example.com/v2');
        $field('languagetool.user_name', $l->t('User name'), $l->t('Only for a server that asks for an account.'));
        $secret('languagetool.api_key', $l->t('API key'));
        $flag('languagetool.ssl_verification', $l->t('Check the certificate of the server'));
        $flag('languagetool.allow_user_settings', $l->t('Let users choose a server and an account of their own'), $l->t('The text of a document can then go to a server that one of its users chose.'));
        ?>

        <h3><?php p($l->t('Translation with DeepL')); ?></h3>
        <?php
        $flag('deepl.enabled', $l->t('Translate with DeepL'), $l->t('The service gets the text that is translated.'));
        $field('deepl.api_url', $l->t('Address of the service'), $l->t('It has to start with https://'), 'https://api.deepl.com/v2/translate');
        $secret('deepl.auth_key', $l->t('Authentication key'));
        $flag('deepl.allow_user_settings', $l->t('Let users use an account of their own'));
        ?>

        <h3><?php p($l->t('User interface and log')); ?></h3>
        <?php
        $choice('user_interface.mode', $l->t('User interface'), ['default', 'compact', 'tabbed']);
        $choice('logging.level', $l->t('Log level'), ['none', 'fatal', 'critical', 'error', 'warning', 'notice', 'information', 'debug', 'trace']);
        ?>

        <h3><?php p($l->t('Limits for each document')); ?></h3>
        <p><?php p($l->t('An empty field leaves the value of the Built-in CODE Server, which the field shows in grey.')); ?></p>
        <?php
        $field('per_document.idle_timeout_secs', $l->t('Close a document that nobody works on after this many seconds'), '', '3600', 'number');
        $field('per_document.idlesave_duration_secs', $l->t('Save a changed document after this many seconds without a change'), $l->t('0 turns it off.'), '30', 'number');
        $field('per_document.autosave_duration_secs', $l->t('Save a changed document at least every so many seconds'), $l->t('0 turns it off.'), '300', 'number');
        $field('per_document.limit_load_secs', $l->t('Longest time to load a document, in seconds'), $l->t('0 is no limit.'), '100', 'number');
        $field('per_document.limit_convert_secs', $l->t('Longest time to convert a document, in seconds'), $l->t('0 is no limit.'), '100', 'number');
        $field('per_document.limit_virt_mem_mb', $l->t('Most memory for a document, in MB'), $l->t('0 is no limit.'), '0', 'number');
        $field('per_document.limit_file_size_mb', $l->t('Largest file that a document may write, in MB'), $l->t('0 is no limit.'), '0', 'number');
        ?>

        <p>
            <input type="submit" class="primary" value="<?php p($l->t('Save')); ?>">
        </p>
    </form>
    <?php endif; ?>
</div>
