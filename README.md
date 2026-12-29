# richdocumentscode

**Collabora Online - Built-in CODE Server (for Nextcloud)**

Created by Collabora Productivity Ltd.

## Features

- This app provides a built-in server with all of the document editing features of Collabora Online.
- Easy to install, for personal use or for small teams.
- A bit slower than a standalone server and without the advanced scalability features.

Collabora Online is a powerful LibreOffice-based online office suite with collaborative editing, which supports all major documents, spreadsheet and presentation file formats and works together with all modern browsers.

## Implementation

The included CODE Server app is provided as an AppImage. When running under Docker/LXC the AppImage
will be unpacked and run, else the host is required to be able to run AppImages which adds a
requirement on FUSE.

Notes:

- On slower systems, the first time the CODE Server is started there may be a noticeable delay (also applies on subsequent runs if `/tmp`, or the [temporary directory](#temporary-directory) set for the app, whenever cleared)

## System requirements

- Linux x86-64 or ARM64 (aarch64) platform
- 2 CPU cores
- 1 GB RAM for a few open documents, and about 100 MB more for each further open document (see [Memory and disk](#memory-and-disk))
- 100 kbit/s network bandwidth / user
- 300 MB space on disk for the app, and in `/tmp`, or in the [temporary directory](#temporary-directory) set for the app, 100 MB and about 15 MB more for each open document. Without FUSE it takes 850 MB more there
- Nextcloud 30 or higher with the [Nextcloud Office app](https://apps.nextcloud.com/apps/richdocuments)
- A glibc based distribution/container ([AppImage does not support musl libc](https://github.com/AppImage/AppImageKit/issues/1015))
- Fontconfig (libfontconfig.so.1 - required by Collabora_Online.AppImage)

### Memory and disk

Measured with CODE 26.04.6 and copies of one short text document, each opened by one user:

| Open documents | Memory | Temporary directory |
|---|---|---|
| 1 | 530 MB | 25 MB |
| 5 | 770 MB | 85 MB |
| 10 | 1070 MB | 165 MB |

The memory goes with the number of open documents and their size, more than with the number of users, as users who edit the same document share one process. Large documents and those with many pictures need much more than these. Besides, the temporary directory holds the log of the CODE Server.

Without FUSE the AppImage unpacks itself in the temporary directory, which takes 850 MB while the CODE Server runs.

The CODE Server removes its files there when it stops. When it is killed, as by a restart of the PHP-FPM service, or the machine stops without shutting it down, its `coolwsd.*` and `appimage_extracted_*` directories stay in the `richdocumentscode-<uid>` directory there. They can be removed while it is not running.

### SELinux

With SELinux enforcing, as on Red Hat Enterprise Linux and AlmaLinux, the web server may not run the CODE Server. These commands allow it. Replace the path with that of the app:

```
semanage fcontext -a -t bin_t '/var/www/html/nextcloud/apps/richdocumentscode/collabora/.*\.AppImage'
chmod +x /var/www/html/nextcloud/apps/richdocumentscode/collabora/*.AppImage
restorecon -v /var/www/html/nextcloud/apps/richdocumentscode/collabora/*.AppImage
semanage port -a -t http_port_t -p tcp 9983
setsebool -P httpd_tmp_exec on
setsebool -P httpd_execmem on
setsebool -P httpd_can_network_relay on
```

- Repeat `chmod` and `restorecon` after each update of the app, which brings a new AppImage.
- `httpd_tmp_exec` and `httpd_execmem` apply to the web server and all PHP applications it runs, which makes an attack on any of them easier. A standalone Collabora Online server does not need them.
- `httpd_can_network_relay` is not needed when `httpd_can_network_connect` is on.
- SELinux still does not let the web server use FUSE, so the AppImage unpacks itself on each start.

Tested on AlmaLinux 9 with Apache and PHP-FPM.

### Optional

- Kernel supporting the FUSE (Filesystem in Userspace)
- FUSE 2 (libfuse.so.2)

**Note:** If FUSE support is not present, a warning (`dlopen(): error loading libfuse.so.2`) will be generated, but then the AppImage will be started with the `--appimage-extract-and-run` parameter automatically as a fallback.

### Port

The CODE Server listens on port 9983 of the local network interface. Set another port, from 1024 to 65535, when a different program uses that one, or when several Nextcloud servers on one machine use the built-in CODE Server. Each of them needs a port of its own, which no other program uses:

```
sudo -u wwwrun php ./occ config:app:set richdocumentscode port --value=9984
```

The CODE Server moves to the new port once a Nextcloud page has been opened. That closes the documents that are open. Another value is ignored, with a warning in `nextcloud.log`.

### Reverse proxy

A reverse proxy in front of Nextcloud has to send the address of the client on in the `X-Forwarded-For` header, as Nextcloud needs it too. The CODE Server converts documents, as for the previews of Nextcloud, only for Nextcloud itself and for clients with a private network address (10.0.0.0/8, 172.16.0.0/12 or 192.168.0.0/16). Without the header every client has the address of the reverse proxy. The same goes for a container network that replaces the addresses of the clients.

### Temporary directory

The CODE Server keeps its files, including its log, in the directory `richdocumentscode-<uid>` of the temporary directory, where `<uid>` is the number of the web server user. Only that user can enter it. The AppImage unpacks itself there too when FUSE is not present. The temporary directory is `/tmp` by default. Where `/tmp` does not allow running programs, as when it is mounted `noexec` on many shared hosts, or is too small, set another directory. It must exist, inside PHP's `open_basedir` when that is set, the web server user must be able to write to it, and programs must be allowed to run from it. A directory only the web server user can write to is best:

```
sudo -u wwwrun php ./occ config:app:set richdocumentscode temp_directory --value=/path/to/directory
```

Without a shell, an admin can set it through Nextcloud's provisioning API instead:

```
curl -u admin -X POST -H 'OCS-APIRequest: true' -d value=/path/to/directory https://cloud.example.com/ocs/v2.php/apps/provisioning_api/api/v1/config/apps/richdocumentscode/temp_directory
```

Use `richdocumentscode_arm64` for the ARM64 app. The CODE Server restarts in the new directory once a Nextcloud page has been opened and Nextcloud Office has checked the server again. A path that is not a directory the web server user can write to is ignored, with a warning in `nextcloud.log`. Delete the setting with `occ config:app:delete richdocumentscode temp_directory` to go back to `/tmp`. Unlike `/tmp`, nothing empties this directory on a reboot: a CODE Server that is killed or that stops with the machine leaves its `coolwsd.*` and `appimage_extracted_*` directories in `richdocumentscode-<uid>` there, which can be removed while it is not running.

### More settings of the CODE Server

An admin can change some settings of the CODE Server, such as the server that checks grammar, on the page Administration settings > Built-in CODE Server of Nextcloud. The port and the temporary directory are there too. The page stores them as app settings, which can also be set on the command line. The settings of the CODE Server are in the app setting `coolwsd_options`, which holds a JSON object of settings, named by their path in `coolwsd.xml`:

```
sudo -u wwwrun php ./occ config:app:set richdocumentscode coolwsd_options --sensitive --value='{"languagetool.enabled": true, "languagetool.base_url": "https://languagetool.example.com/v2"}'
```

These settings can be changed:

- `languagetool.enabled`, `languagetool.base_url`, `languagetool.user_name`, `languagetool.api_key`, `languagetool.ssl_verification` and `languagetool.allow_user_settings`
- `deepl.enabled`, `deepl.api_url`, `deepl.auth_key` and `deepl.allow_user_settings`
- `logging.level`
- `user_interface.mode`
- `per_document.idle_timeout_secs`, `per_document.idlesave_duration_secs`, `per_document.autosave_duration_secs`, `per_document.limit_load_secs`, `per_document.limit_convert_secs`, `per_document.limit_virt_mem_mb` and `per_document.limit_file_size_mb`

Any other name, or a value that does not fit, is ignored with a warning in `nextcloud.log`. A value cannot have a space or a `$` in it. The [SDK documentation](https://sdk.collaboraonline.com/docs/installation/Configuration.html) describes the settings. LanguageTool and DeepL get the text of the documents they check or translate, and their addresses have to start with `https://`. With `languagetool.allow_user_settings` or `deepl.allow_user_settings` each user can choose the server and the account in their own settings. A document is checked for everyone who has it open with the settings of one of them, so the text can go to a server that one user chose. They are off by default. The CODE Server gets the settings on its command line, so other users with a login on the same machine can see an API key there.

The CODE Server restarts with the new settings once a Nextcloud page has been opened and Nextcloud Office has checked the server again. That closes the documents that are open.

## Installation

The download is rather big (~300 MB) so it is possible you will experience a time-out if using the web interface to install from the AppStore. Using the OCC command line tool is suggested for reliability:

```
sudo -u wwwrun php -d memory_limit=512M ./occ app:install richdocumentscode
```

Where `wwwrun` is the user of your web server. This is `www-data` on Debian, Ubuntu and derivatives, `wwwrun` on SUSE based distributions, `apache` on Red Hat/Fedora and `http` on Arch linux and derivatives.

`richdocumentscode` is only for architecture x86_64. If you want to install the app for ARM64, install `richdocumentscode_arm64`:

```
sudo -u wwwrun php -d memory_limit=512M ./occ app:install richdocumentscode_arm64
```

Updates can be done like this:

```
sudo -u wwwrun php -d memory_limit=512M ./occ app:update --all
```

Of course, alternatively you could increase memory usage and PHP time-outs by default, see the [Nextcloud documentation.](https://docs.nextcloud.com/server/latest/admin_manual/configuration_files/big_file_upload_configuration.html?highlight=php%20timeout#configuring-your-web-server)

## Troubleshooting

- Make sure you have enough disk space
- Behind a reverse proxy that changes the protocol, the host or the path on the way, such as one that serves Nextcloud under a directory, set `overwriteprotocol`, `overwritehost` and `overwritewebroot` in Nextcloud's `config.php` as the [Nextcloud documentation](https://docs.nextcloud.com/server/latest/admin_manual/configuration_server/reverse_proxy_configuration.html) describes. The built-in server's URLs follow these settings.
- If the editor starts loading and then shows "Well, this is embarrassing, we cannot connect to your document" or "The server has been disconnected", and `coolwsd.log` has nothing about it, a web server rate limiter may be refusing the requests. The editor sends all its messages as many small POST requests to the same path, `apps/richdocumentscode/proxy.php`, and rate limiters such as Apache's `mod_evasive` count requests per URL, so with the default `DOSPageCount 2` (per one-second `DOSPageInterval`) they block the client and every later request, including reconnects. The refused request is answered by the web server's own error page and never reaches `coolwsd`. Raise the limit, for example `DOSPageCount 50`, or add your network to `DOSWhitelist` (for example `DOSWhitelist 192.168.1.*`), and reload Apache.
- Check the logs:
  - `nextcloud.log`
  - container logs (if applicable)
  - `/tmp/richdocumentscode-*/coolwsd.*/coolwsd.log` (on your host or in the container's `/tmp` if applicable), or `richdocumentscode-*/coolwsd.*/coolwsd.log` in the [temporary directory](#temporary-directory) set for the app

## Testing with a local Collabora Online build

These instructions explain how to test this app with a local development build of Collabora Online. This is useful for testing patches and new features in Collabora Online before they are released.

### Prerequisites

- A local Nextcloud development instance running on `http`. Using `http` simplifies the setup by avoiding the need for SSL certificates.
- A local clone of the [Collabora Online repository](https://github.com/CollaboraOnline/online).

### 1. Build Collabora Online

First, you need to build Collabora Online from source.

1. Navigate to your local Collabora Online repository:

   ```bash
   cd /path/to/your/collabora/online/repo
   ```

2. Build Collabora Online. Using the `-j` flag with the number of your CPU cores will speed up the process significantly.

   ```bash
   make -j$(nproc)
   ```

### 2. Run local Collabora Online server

Once the build is complete, run the following command from the root of your Collabora Online repository to start the development server:

```bash
./coolwsd --o:sys_template_path="$PWD/systemplate" \
          --o:child_root_path="$PWD/master/jails" \
          --o:cache_files.path="$PWD/cache" \
          --o:admin_console.username=admin \
          --o:admin_console.password=admin \
          --o:ssl.enable=false \
          --port=9983 \
          --o:security.capabilities=false \
          --o:security.seccomp=false \
          --o:net.proxy_prefix=true
```

This command starts the Collabora Online server (`coolwsd`) without SSL, listening on port 9983.

### 3. Configure `richdocumentscode` app

To make the `richdocumentscode` app work with your local Collabora Online server, you need to make a few modifications.

1. **Clone the app:** If you haven't already, clone the `richdocumentscode` repository into your Nextcloud `apps` directory.

2. **Modify `proxy.php`:** You need to edit `proxy.php` in the `richdocumentscode` app directory.

   Open `proxy.php` and apply the following changes:

   - **Update Server IP Address:** If you are running [nextcloud-docker-dev](https://github.com/juliusknorr/nextcloud-docker-dev), you must replace the `localhost` with your host machine's local network IP address. Find all occurrences of `localhost` and replace them with your IP.

   - **Bypass Server Checks:** To connect to your local `coolwsd` instance, you need to bypass the standard server checks.

     - In the `isCoolwsdRunning()` function, add `return true;` at the beginning.

       ```php
       function isCoolwsdRunning()
       {
           return true;
           // ... original code
       }
       ```

     - In the `checkCoolwsdSetup()` function, add `return '';` at the beginning.

       ```php
       function checkCoolwsdSetup()
       {
           return '';
           // ... original code
       }
       ```

      - Change `expVer` to `%COOLWSD_VERSION_HASH%`, i.e. to this literal placeholder, because otherwise the expected and the actual git hashes may not match, and server will always return 'restarting' status instead of 'OK'.

   > **Note:** These changes are for development purposes only and should not be used in a production environment.

3. **Configure Nextcloud Office:** In your Nextcloud instance, go to **Settings > Office**.
   - Select **Use the built-in CODE**.

### Important Considerations

- **Bypassing Localhost Restrictions in Collabora Online**: For some testing scenarios, you might need to modify the Collabora Online source code to remove restrictions on local connections. Search for and comment out any lines containing `socket->isLocal()` in the Collabora Online source code if you encounter connection issues.
