## 26.4.701 - 2026-12-29
### New feature:
- Settings form on the page Administration settings > Built-in CODE Server, for the port, the temporary directory and some settings of the CODE Server
- #209 `coolwsd_options` app setting for LanguageTool, DeepL, the log level, the user interface mode and limits for each document
- #179 `port` app setting, so that several Nextcloud servers on one machine can use the built-in CODE Server
- #205 #27 `temp_directory` app setting, for hosts where `/tmp` does not allow running programs or is too small
- #102 Greek and Hungarian spelling dictionaries
### Fix:
- #324 The AppImage starts with FUSE 3 too
- #364 Closing a document no longer logs an HTTP 500 error. When the CODE Server sends no answer, proxy.php answers 502 or 504 and names the request in the log
- #366 Name the PHP setting that dropped an uploaded file, such as the content of a paste, and keep the names of the parts of an upload
- #187 The log of the CODE Server is rotated at 10 MB
- #52 #264 #269 README: measured memory and disk needs, SELinux, reverse proxy
### Compatibility:
- The CODE Server keeps its files, including its log, in the directory `richdocumentscode-<uid>` of the temporary directory, and no longer in the temporary directory itself
- The cookies of Nextcloud are no longer passed on to the CODE Server
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.7-1](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.7-1)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.603 - 2026-11-22
### Fix:
- #367 start coolwsd after an app update without waiting five minutes
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.6-2](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.6-2)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.602 - 2026-11-20
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.6-2](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.6-2)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.502 - 2026-10-23
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.5-2](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.5-2)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.402 - 2026-09-24
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.4-2](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.4-2)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.303 - 2026-09-11
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.3-3](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.3-3)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.302 - 2026-08-31
### Fix:
- #345 Get URL generator and app manager from settings object (fixes admin settings on Nextcloud 34)
- Return 5xx status codes for server-side errors in proxy.php
### Compatibility:
- Require Nextcloud 30 or later
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.3-2](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.3-2)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.104 - 2026-06-07
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.1-4](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.1-4)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 26.4.103 - 2026-06-03
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-26.04.1-3](https://github.com/CollaboraOnline/online.mirror/releases/tag/cp-26.04.1-3)
- See also: [CODE 26.04 release notes](https://www.collaboraoffice.com/code-26-04-release-notes/)

## 25.4.904 - 2026-03-22
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.9-4](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.9-4)
- Collabora Office tag [cp-25.04.9-4](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.9-4)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.903 - 2026-03-16
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.9-3](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.9-3)
- Collabora Office tag [cp-25.04.9-3](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.9-3)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.902 - 2026-02-26
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.9-2](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.9-2)
- Collabora Office tag [cp-25.04.9-2](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.9-2)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.901 - 2026-02-16
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.9-1](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.9-1)
- Collabora Office tag [cp-25.04.9-1](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.9-1)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.802 - 2026-01-28
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.8-2](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.8-2)
- Collabora Office tag [cp-25.04.8-2](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.8-2)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.702 - 2025-11-17
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.7-2](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.7-2)
- Collabora Office tag [cp-25.04.7-2](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.7-2)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.602 - 2025-10-16
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.6-2](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.6-2)
- Collabora Office tag [cp-25.04.6-2](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.6-2)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.504 - 2025-09-26
### Fix:
- #322 ProxyProtocol: improve proxy protocol message parsing and ordering
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.5-4](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.5-4)
- Collabora Office tag [cp-25.04.5-3](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.5-3)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.503 - 2025-09-25
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.5-3](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.5-3)
- Collabora Office tag [cp-25.04.5-3](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.5-3)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.403 - 2025-08-22
### Fixes:
- Collabora Online user settings on Nextcloud user/admin settings pages come through the proxy
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.4-3](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.4-3)
- Collabora Office tag [cp-25.04.4-3](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.4-3)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.301 - 2025-06-20
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.3-1](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.3-1)
- Collabora Office tag [cp-25.04.3-1](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.3-1)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 25.4.202 - 2025-05-30
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-25.04.2-2](https://github.com/CollaboraOnline/online/releases/tag/cp-25.04.2-2)
- Collabora Office tag [cp-25.04.2-2](https://git.libreoffice.org/core/+/refs/tags/cp-25.04.2-2)
- See also: [CODE 25.04 release notes](https://www.collaboraoffice.com/code-25-04-release-notes/)

## 24.4.1303 - 2025-04-11
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.13-3](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.13-3)
- Collabora Office tag [cp-24.04.13-3](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.13-3)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.1302 - 2025-03-13
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.13-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.13-2)
- Collabora Office tag [cp-24.04.13-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.13-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.1204 - 2025-02-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.12-4](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.12-4)
- Collabora Office tag [cp-24.04.12-4](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.12-4)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.1103 - 2025-01-10
### Fixes
- #270 http_response_code(): Cannot set response code - headers already sent
- #286 Cannot set response code - headers already sent - richdocumentscode/proxy.php on line 296
- #295 coolwsd restart: expVer is 10 chars long but only 8 chars are expected
- #298 Collabora_Online segfault on Debian 12 under AMD-based KVM
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.11-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.11-2)
- Collabora Office tag [cp-24.04.11-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.11-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.1102 - 2025-01-09
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.11-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.11-2)
- Collabora Office tag [cp-24.04.11-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.11-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.1002 - 2024-12-05
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.10-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.10-2)
- Collabora Office tag [cp-24.04.10-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.10-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.902 - 2024-11-07
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.9-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.9-2)
- Collabora Office tag [cp-24.04.9-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.9-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.802 - 2024-10-11
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.8-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.8-2)
- Collabora Office tag [cp-24.04.8-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.8-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.702 - 2024-09-12
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.7-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.7-2)
- Collabora Office tag [cp-24.04.7-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.7-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.701 - 2024-08-30
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.7-1](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.7-1)
- Collabora Office tag [cp-24.04.7-1](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.7-1)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.602 - 2024-08-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.6-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.6-2)
- Collabora Office tag [cp-24.04.6-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.6-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.502 - 2024-07-17
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.5-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.5-2)
- Collabora Office tag [cp-24.04.5-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.5-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.402 - 2024-06-21
### Fixes:
- #238 - documents created from templates were not saved
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.4-2](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.4-2)
- Collabora Office tag [cp-24.04.4-2](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.4-2)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.201 - 2024-05-15
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.2-1](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.2-1)
- Collabora Office tag [cp-24.04.2-1](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.2-1)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 24.4.103 - 2024-04-22
- This is a major new release based on Collabora Online Development Edition 24.04
- Compatibility set with Nextcloud 29
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-24.04.1-3](https://github.com/CollaboraOnline/online/releases/tag/cp-24.04.1-3)
- Collabora Office tag [cp-24.04.1-3](https://git.libreoffice.org/core/+/refs/tags/cp-24.04.1-3)
- See also: [CODE 24.04 release notes](https://www.collaboraoffice.com/code-24-04-release-notes/)

## 23.5.1001 - 2024-03-28
### Fixes:
- Fixed regression: allow insertion of images from Nextcloud to the document
- Fixed startup when IPv6 is disabled
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.10-1](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.10-1)
- Collabora Office tag [cp-23.05.10-1](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.10-1)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.904 - 2024-03-08
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.9-4](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.9-4)
- Collabora Office tag [cp-23.05.9-4](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.9-4)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.902 - 2024-02-15
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.9-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.9-2)
- Collabora Office tag [cp-23.05.9-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.9-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.901 - 2024-02-15
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.9-1](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.9-1)
- Collabora Office tag [cp-23.05.9-1](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.9-1)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.705 - 2024-01-22
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.7-5](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.7-5)
- Collabora Office tag [cp-23.05.7-5](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.7-5)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.702 - 2024-01-12
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.7-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.7-2)
- Collabora Office tag [cp-23.05.7-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.7-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.604 - 2023-12-20
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.6-4](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.6-4)
- Collabora Office tag [cp-23.05.6-4](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.6-4)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.602 - 2023-12-05
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.6-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.6-2)
- Collabora Office tag [cp-23.05.6-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.6-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.601 - 2023-12-04
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.6-1](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.6-1)
- Collabora Office tag [cp-23.05.6-1](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.6-1)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.503 - 2023-10-30
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.5-3](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.5-3)
- Collabora Office tag [cp-23.05.5-3](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.5-3)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.502 - 2023-10-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.5-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.5-2)
- Collabora Office tag [cp-23.05.5-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.5-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.403 - 2023-10-13
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.4-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.4-2)
- Collabora Office tag [cp-23.05.4-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.4-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.402 - 2023-09-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.4-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.4-2)
- Collabora Office tag [cp-23.05.4-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.4-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.401 - 2023-09-13
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.4-1](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.4-1)
- Collabora Office tag [cp-23.05.4-1](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.4-1)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.301 - 2023-08-30
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.3-1](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.3-1)
- Collabora Office tag [cp-23.05.3-1](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.3-1)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.202 - 2023-08-06
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.2-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.2-2)
- Collabora Office tag [cp-23.05.2-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.2-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.104 - 2023-07-11
- Fixed https://github.com/CollaboraOnline/online/issues/6803 made snackbar non-modal
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.1-3](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.1-3)
- Collabora Office tag [cp-23.05.1-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.1-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.103 - 2023-06-29
- Fixed a typo in proxy.php #229
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.1-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.1-2)
- Collabora Office tag [cp-23.05.1-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.1-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.102 - 2023-06-28
- Drop support of PHP 7.2
- Support only maintained versions of Nextcloud: 25, 26, 27
- Use the remote font config URL from Nextcloud
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.1-2](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.1-2)
- Collabora Office tag [cp-23.05.1-2](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.1-2)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.5 - 2023-06-12
- This is a major new release based on Collabora Online Development Edition 23.05
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.0-5](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.0-5)
- Collabora Office tag [cp-23.05.0-5](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.0-5)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 23.5.4 - 2023-06-11
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-23.05.0-4](https://github.com/CollaboraOnline/online/releases/tag/cp-23.05.0-4)
- Collabora Office tag [cp-23.05.0-4](https://git.libreoffice.org/core/+/refs/tags/cp-23.05.0-4)
- See also: [CODE 23.05 release notes](https://www.collaboraoffice.com/code-23-05-release-notes/)

## 22.5.1301 - 2023-04-14
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.13-1](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.13-1)
- Collabora Office tag [cp-22.05.13-1](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.13-1)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.1201 - 2023-03-16
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.12-1](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.12-1)
- Collabora Office tag [cp-22.05.11-1](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.11-1)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.1002 - 2023-02-22
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.10-2](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.10-2)
- Collabora Office tag [cp-22.05.10-2](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.10-2)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.802 - 2022-11-10
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.8-2](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.8-2)
- Collabora Office tag [cp-22.05.8-2](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.8-2)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.701 - 2022-10-22
### AppImage version:
- Compatible with Nextcloud 25
- Collabora Online Development Edition (CODE) tag [cp-22.05.7-2](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.7-2)
- Collabora Office tag [cp-22.05.7-2](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.7-2)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.502 - 2022-08-05
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.5-2](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.5-2)
- Collabora Office tag [cp-22.05.5-2](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.5-2)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.401 - 2022-07-13
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.4-1](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.4-1)
- Collabora Office tag [cp-22.05.4-1](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.4-1)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 22.5.301 - 2022-06-29
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-22.05.3-1](https://github.com/CollaboraOnline/online/releases/tag/cp-22.05.3-1)
- Collabora Office tag [cp-22.05.3-1](https://git.libreoffice.org/core/+/refs/tags/cp-22.05.3-1)
- See also: [CODE 22.05 release notes](https://www.collaboraoffice.com/code-22-05-release-notes/)

## 21.11.502 - 2022-06-12
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.5-2](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.5-2)
- Collabora Office tag [cp-21.06.31-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.31-1)
- See also: [CODE 21.11 release notes](https://www.collaboraoffice.com/code-21-11-release-notes/)

## 21.11.402 - 2022-05-02
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.4-2](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.4-2)
- Collabora Office tag [cp-21.06.28-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.28-1)
- See also: [CODE 21.11 release notes](https://www.collaboraoffice.com/code-21-11-release-notes/)

## 21.11.306 - 2022-04-12
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.3-6](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.3-6)
- Collabora Office tag [cp-21.06.26-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.26-1)
- See also: [CODE 21.11 release notes](https://www.collaboraoffice.com/code-21-11-release-notes/)

## 21.11.204 - 2022-03-03
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.2-4](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.2-4)
- Collabora Office tag [cp-21.06.20-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.20-1)
- See also: [CODE 21.11 release notes](https://www.collaboraoffice.com/code-21-11-release-notes/)

## 21.11.203 - 2022-03-01
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.2-3](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.2-3)
- Collabora Office tag [cp-21.06.18-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.18-1)

## 21.11.202 - 2022-02-22
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.2-2](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.2-2)
- Collabora Office tag [cp-21.06.17-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.17-1)

## 21.11.103 - 2022-01-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.1-3](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.1-3)
- Collabora Office tag [cp-21.06.13-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.13-1)

## 21.11.6 - 2021-12-16
### Fixes:
- Theming
- A few crashers
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.0-6](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.0-6)
- Collabora Office tag [cp-21.06.10-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.10-1)

## 21.11.4 - 2021-12-03
### Major new release based on CODE 21.11
- See the [release announcement](https://www.collaboraoffice.com/press-releases/code-21-11-delivers-key-features-for-secure-easier-and-faster-online-document-collaboration/)
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-21.11.0-4](https://github.com/CollaboraOnline/online/releases/tag/cp-21.11.0-4)
- Collabora Office tag [cp-21.06.9-1](https://git.libreoffice.org/core/+/refs/tags/cp-21.06.9-1)

## 6.4.1303 - 2021-10-19
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.13-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.13-3)
- Collabora Office tag [cp-6.4-49](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-49)

## 6.4.1103 - 2021-09-21
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.11-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.11-3)
- Collabora Office tag [cp-6.4-48](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-48)

## 6.4.1004 - 2021-07-16
### Fixed:
- Support of Nextcloud 22
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.10-4](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.10-4)
- Collabora Office tag [cp-6.4-44](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-44)

## 6.4.1003 - 2021-07-07
### Fixed:
- Translation updates
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.10-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.10-3)
- Collabora Office tag [cp-6.4-44](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-44)

## 6.4.1002 - 2021-07-05
### Fixed:
- Translation updates
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.10-2](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.10-2)
- Collabora Office tag [cp-6.4-43](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-43)

## 6.4.806 - 2021-05-20
### Fixed:
- Use 'upload_tmp_dir' when available for PID and LOCK files #132
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.8-6](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.8-6)
- Collabora Office tag [cp-6.4-38](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-38)

## 6.4.705 - 2021-03-22
### Fixed:
- fixed a startup issue on RPi
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.7-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.7-3)
- Collabora Office tag [cp-6.4-31](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-31)

## 6.4.704 - 2021-03-21
### Fixed:
- fixes related to app:check-code (fixes #118)
- call clearstatcache() whenever seems to be necessary
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.7-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.7-3)
- Collabora Office tag [cp-6.4-31](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-31)

## 6.4.703 - 2021-03-20
### Fixed:
- fixed upgrade from previous version
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.7-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.7-3)
- Collabora Office tag [cp-6.4-31](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-31)

## 6.4.702 - 2021-03-19
### Fixed:
- fix startup problems when exec() is disabled (#100)
- prefix internal URLs with index.php/ (#103 and #59)
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.7-2](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.7-2)
- Collabora Office tag [cp-6.4-30](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-30)

## 6.4.608 - 2021-03-13
### Fixed:
- use posix_kill() instead of querying /proc
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.6-8](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.6-8)
- Collabora Office tag [cp-6.4-28](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-28)

## 6.4.607 - 2021-03-06
### Fixed:
- get cached hosting/capabilities (faster start)
- Fix ARM64 app name in info.xml (fixes #99)
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.6-7](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.6-7)
- Collabora Office tag [cp-6.4-28](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-28)

## 6.4.606 - 2021-03-01
### Fixed:
- Reduced AppImage size (removed some fonts and unused files)
- Support Nextcloud 21 #108
- Use port 9983 instead of 9982 which is used by tvheadend #110
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.6-6](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.6-6)
- Collabora Office tag [cp-6.4-27](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-27)

## 6.4.601 - 2021-02-11
### Fixed:
- remove stale lockfile
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.6-1](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.6-1)
- Collabora Office tag [cp-6.4-23](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-23)

## 6.4.503 - 2021-02-05
### Fixed:
- fixed logical error in startup code
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.5-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.5-3)
- Collabora Office tag [cp-6.4-22](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-22)

## 6.4.403 - 2021-02-01
### Fixed:
- do not start coolwsd if it is started already (better fix)
- fix crash with libfontconfig in Nextcloud snap
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.4-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.4-3)
- Collabora Office tag [cp-6.4-20](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-20)

## 6.4.303 - 2021-01-17
### Fixed:
- do not start coolwsd if it is started already
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.3-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.3-3)
- Collabora Office tag [cp-6.4-19](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-19)

## 6.4.302 - 2021-01-12
### Fixed:
- pidof was not available under Nextcloud snap, use pidfile instead
- disown was not available under Nextcloud snap's default shell (dash), force bash
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.3-2](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.3-2)
- Collabora Office tag [cp-6.4-19](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-19)

## 6.4.301 - 2021-01-08
### Fixed:
- Translation updates
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.3-1](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.3-1)
- Collabora Office tag [cp-6.4-19](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-19)

## 6.4.203 - 2020-12-19
### Fixed:
- Fixed user ID check in Nextcloud snap: https://github.com/nextcloud/richdocuments/issues/1282
- Translation updates
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.2-3](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.2-3)
- Collabora Office tag [cp-6.4-15](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-15)

## 6.4.202 - 2020-12-03
### Fixed:
- Check permissions before chmod
- Translation updates
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.2-2](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.2-2)
- Collabora Office tag [cp-6.4-15](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-15)

## 6.4.14 - 2020-10-28
### Fixed:
- Add Collabora Office's program directory to LD_LIBRARY_PATH in AppImage on ARM64, in order to find the right libxml2.so
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.0-14](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.0-14)
- Collabora Office tag [cp-6.4-10](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-10)

## 6.4.13 - 2020-10-25
### New feature:
- New major release based on CODE 6.4
- Freeze rows and columns in spreadsheets
- PDF annotation
### Fixed:
- Update location of screenshots
- Update default AppImage url
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-6.4.0-13](https://github.com/CollaboraOnline/online/releases/tag/cp-6.4.0-13)
- Collabora Office tag [cp-6.4-9](https://git.libreoffice.org/core/+/refs/tags/cp-6.4-9)

## 4.2.900 - 2020-10-15
### Fixed:
- ARM64 detection
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.9-1](https://github.com/CollaboraOnline/online/releases/tag/cp-4.2.9-1)
- Collabora Office tag [cp-6.2-24](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-24)

## 4.2.800 - 2020-09-08
### New feature:
- Search in embedded PDF files
### Fixed:
- Small UI fixes and improved translations
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.8-1](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.8-1)
- Collabora Office tag [cp-6.2-23](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-23)

## 4.2.602 - 2020-07-31
### New feature:
- Possibility to lock the document for editing
- Add support for BreadcrumbDocName
### Fixed:
- Fixed Chinese (Taiwan) localization
- Fixed displaying of close button
- Send Action_Save_Resp when notification was requested on save as
- Fixed clipboard handling when copying is disabled
- Other small cosmetic fixes
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.6-2](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.6-2)
- Collabora Office tag [cp-6.2-21](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-21)

## 4.2.503 - 2020-06-29
### New feature:
- Added localizations of admin panel strings
### Fixed:
- Fixed image URLs of help and about box logo
- Fixed default user avatar image
- Fixed sidebar panel scrolling
- Fixed messed up view when deleting from multiline content in Calc
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.5-3](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.5-3)
- Collabora Office tag [cp-6.2-18](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-18)

## 4.2.407 - 2020-06-23
### Fixed:
- Another try for the right check how to detect musl-based distros
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.4-6](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-6)
- Collabora Office tag [cp-6.2-17](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-17)

## 4.2.406 - 2020-06-22
### Fixed:
- Better check for the fail on musl-based distros
- Try to set en_US.UTF-8 locale, if C.UTF-8 locale is not available
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.4-6](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-6)
- Collabora Office tag [cp-6.2-17](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-17)

## 4.2.405 - 2020-06-21
### New feature:
- Compatibility with snap: it needs a specific unix socket name
### Fixed:
- Fixed 'Save as' and 'Insert local image' features
- Fixed Chinese (Taiwan) localization of sidebar
- Fixed a crash in Japanese Calc
- Disabled tooltips on Calc formula bar, that overlapped the entered text
- Fixed: in Impress hyperlink were inserted as button instead of text object
- Fixed: in Writer first-line indent, paragraph indent, and tab spaces on ruler
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.4-5](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-5)
- Collabora Office tag [cp-6.2-17](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-17)

## 4.2.404 - 2020-06-09
### New feature:
- Add the Admin Settings page in Nextcloud
- Add 'Remove tabstop' option to ruler
### Fixed:
- Fixed 'Download as' and 'Print' features
- Re-try with --appimage-extract-and-run when normal run of AppImage fails.
- Check for fontconfig in proxy.php?status
- Show icons on mobile user interface
- Do not check for root user when started with --disable-cool-user-checking (snap)
- Disable seccomp for AppImage
- Make native drawing of FormattedField work [tdf#133498](https://bugs.documentfoundation.org/show_bug.cgi?id=133498)
- Don't enter the OLE editing mode right after inserting a chart.
- Formula bar: missing text selection handles
- Make sure document title bar is not above dialogs
- Do not flicker during zoom in Writer
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.4-3](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-3)
- Collabora Office tag [cp-6.2-15](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-15)

## 4.2.403 - 2020-06-02
### Fixed:
- Disabled Welcome message, because links did not work
### AppImage version:
- Collabora Online Development Edition (CODE) tag [cp-4.2.4-2](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-2)
- Collabora Office tag [cp-6.2-14](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-14)

## 4.2.402 - 2020-06-02
- First public release, based on:
  - Collabora Online Development Edition (CODE) tag [cp-4.2.4-2](https://git.libreoffice.org/online/+/refs/tags/cp-4.2.4-2)
  - Collabora Office tag [cp-6.2-14](https://git.libreoffice.org/core/+/refs/tags/cp-6.2-14)
