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

namespace OCA\RichDocumentsCODE\Controller;

use OCA\RichDocumentsCODE\HostConfig;
use OCA\RichDocumentsCODE\HostFile;
use OCA\RichDocumentsCODE\Settings\Form;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\FrontpageRoute;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\IAppConfig;
use OCP\IRequest;
use OCP\IURLGenerator;

class SettingsController extends Controller
{
    public function __construct(
        string $appName,
        IRequest $request,
        private readonly IAppConfig $appConfig,
        private readonly IURLGenerator $urlGenerator,
    ) {
        parent::__construct($appName, $request);
    }

    // The text of a field of the form, or "" when the form sent none
    private function field(string $name): string
    {
        $value = $this->request->getParam($name, "");
        return is_string($value) ? trim($value) : "";
    }

    // The names that a group of fields of the form was sent with
    private function names(string $group): array
    {
        $values = $this->request->getParam($group, []);
        return is_array($values) ? array_map('strval', array_keys($values)) : [];
    }

    // Stores the app setting as text, also over a value that was stored with another type, or
    // deletes it when the value is ""
    private function store(string $key, string $value, bool $sensitive = false): void
    {
        if ($value === "")
        {
            $this->appConfig->deleteKey($this->appName, $key);
            return;
        }
        try
        {
            $this->appConfig->setValueString($this->appName, $key, $value, sensitive: $sensitive);
        }
        catch (\Throwable $e)
        {
            $this->appConfig->deleteKey($this->appName, $key);
            $this->appConfig->setValueString($this->appName, $key, $value, sensitive: $sensitive);
        }
    }

    // Stores what the form of the admin settings page sent, and goes back to the page. A value that
    // does not fit is not stored, and the page tells which. Nextcloud lets only an admin call this,
    // and only with the request token of the page.
    #[FrontpageRoute(verb: 'POST', url: '/settings')]
    public function save(): RedirectResponse
    {
        $refused = [];

        $port = $this->field('port');
        if ($port === "" || HostFile::isValidPort($port))
            $this->store('port', $port);
        else
            $refused[] = 'port';

        $directory = $this->field('temp_directory');
        if ($directory === "" || HostConfig::isUsableTmpDirectory($directory))
            $this->store('temp_directory', $directory);
        else
            $refused[] = 'temp_directory';

        try
        {
            $stored = HostFile::optionsFromJson($this->appConfig->getValueString($this->appName, 'coolwsd_options')) ?? [];
        }
        catch (\Throwable $e)
        {
            // The setting was stored with another type than string
            $stored = [];
        }
        $values = $this->request->getParam('options', []);
        [$options, $refusedOptions] = Form::options($stored, is_array($values) ? $values : [], $this->names('flags'), $this->names('delete'));
        // The options can hold API keys
        $this->store('coolwsd_options', Form::json($options), true);

        $parameters = ['section' => $this->appName, 'saved' => 1];
        $refused = array_merge($refused, $refusedOptions);
        if ($refused !== [])
            $parameters['refused'] = implode(',', $refused);
        return new RedirectResponse($this->urlGenerator->linkToRoute('settings.AdminSettings.index', $parameters));
    }
}
