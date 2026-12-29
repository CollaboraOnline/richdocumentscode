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

namespace OCA\RichDocumentsCODE\Settings;

use OCA\RichDocumentsCODE\HostConfig;
use OCA\RichDocumentsCODE\HostFile;
use OCP\App\IAppManager;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IAppConfig;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\Settings\ISettings;
use OCP\Util;

class Admin implements ISettings
{
	public function __construct(
		private readonly IAppManager $appManager,
		private readonly IURLGenerator $urlGenerator,
		private readonly IAppConfig $appConfig,
		private readonly IRequest $request,
		private readonly HostConfig $hostConfig,
	) {
	}

    // The text of an app setting, or "" when it was stored with another type than string
    private function setting(string $key): string
    {
        try
        {
            return $this->appConfig->getValueString($this->getSection(), $key);
        }
        catch (\Throwable $e)
        {
            return "";
        }
    }

    // What the form of the settings shows: the stored settings without the secrets, what the last
    // save refused, and what the built-in office server cannot use in Nextcloud's settings as they
    // are now
    private function formParameters(): array
    {
        $appId = $this->getSection();
        $this->hostConfig->update();

        $stored = HostFile::optionsFromJson($this->setting('coolwsd_options')) ?? [];
        $options = array_filter($stored, fn ($value, $name) => HostFile::isValidOption($name, $value), ARRAY_FILTER_USE_BOTH);
        $flags = [];
        foreach (Form::FLAGS as $name => $default)
            $flags[$name] = ($options[$name] ?? ($default ? 'true' : 'false')) === 'true';
        // Only the names of the fields of the form count
        $fields = array_merge(['port', 'temp_directory'], HostFile::optionNames());
        $refused = $this->request->getParam('refused', "");

        return [
            'saveUrl' => $this->urlGenerator->linkToRoute("$appId.settings.save"),
            'port' => $this->hostConfig->portSetting($appId),
            'defaultPort' => HostFile::DEFAULT_PORT,
            'tmpDirectory' => trim($this->setting('temp_directory')),
            'options' => array_diff_key($options, array_flip(Form::SECRETS)),
            'flags' => $flags,
            'storedSecrets' => array_values(array_intersect(Form::SECRETS, array_keys($options))),
            'saved' => $this->request->getParam('saved') === '1',
            'refused' => array_values(array_intersect($fields, is_string($refused) ? explode(',', $refused) : [])),
            'warnings' => $this->hostConfig->warnings(),
        ];
    }

    /**
     * @return TemplateResponse
     */
    public function getForm()
    {
        $isEnabled = 'no';
        $absoluteUrl = '/';
        $absoluteUrlAdmin = '/';
        $absoluteUrlAppInstall = '/';
        $appArch = 'x86_64';

        $absoluteUrl = $this->urlGenerator->getAbsoluteURL('/index.php/settings/apps/app-bundles/richdocuments');
        $absoluteUrlAdmin = $this->urlGenerator->getAbsoluteURL('/index.php/settings/admin/richdocuments');
        $absoluteUrlAppInstall = $this->urlGenerator->getAbsoluteURL('/index.php/settings/apps/app-bundles/richdocumentscode');

        if ($this->getSection() === 'richdocumentscode_arm64') {
            $appArch = 'aarch64';
        }

        if ($this->appManager->isEnabledForUser('richdocuments')) {
            $isEnabled = 'yes';
        }

        $parameters = [
            'richdocumentsEnabled'    => $isEnabled,
            'richdocumentsURL'    => $absoluteUrl,
            'richdocumentsAdminURL'    => $absoluteUrlAdmin,
            'appArch'   => $appArch,
            'appInstallUrl'    => $absoluteUrlAppInstall
        ] + $this->formParameters();

        Util::addStyle($this->getSection(), 'admin');
        return new TemplateResponse('richdocumentscode', 'admin', $parameters);
    }

    /**
     * @return string the section ID, e.g. 'sharing'
     */
    public function getSection()
    {
        return 'richdocumentscode';
    }

    /**
     * @return int whether the form should be rather on the top or bottom of
     * the admin section. The forms are arranged in ascending order of the
     * priority values. It is required to return a value between 0 and 100.
     */
    public function getPriority()
    {
        return 0;
    }
}
