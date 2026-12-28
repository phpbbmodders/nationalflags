# National Flags

[![Tests](https://github.com/phpbbmodders/nationalflags/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/nationalflags/actions/workflows/tests.yml) [![Lint](https://github.com/phpbbmodders/nationalflags/actions/workflows/lint.yml/badge.svg)](https://github.com/phpbbmodders/nationalflags/actions/workflows/lint.yml)

Lets members choose a national flag, shows it around the board, and lists the most chosen flags on the index.

## Features

- Members choose a flag in their profile and, optionally, when registering. The flag can be required.
- The flag shows on posts, profiles, private messages, the memberlist, search results and next to user names in forum views. It can be turned off for posts, forum views, the memberlist and search results, and the position on posts, profiles and private messages is configurable.
- The index lists the most chosen flags. The header links to a list of every flag in use, and each flag links to the members who chose it.
- Flag management in the ACP: add, edit and delete flags, and upload new flag images.
- Settings under **ACP → Extensions → National Flags**.

## Screenshots

<a href="docs/images/screenshots/nationalflags-index.png"><img src="docs/images/screenshots/nationalflags-index.png" alt="The most chosen flags on the index" width="640" height="48"></a>

<a href="docs/images/screenshots/nationalflags-flag-users.png"><img src="docs/images/screenshots/nationalflags-flag-users.png" alt="The members who chose the United States flag" width="640" height="123"></a>

<a href="docs/images/screenshots/nationalflags-ucp-profile.png"><img src="docs/images/screenshots/nationalflags-ucp-profile.png" alt="Choosing a flag in the UCP" width="640" height="247"></a>

More, with captions: [all screenshots](docs/images/screenshots/README.md).

## Requirements

- phpBB 3.3.19 or later
- PHP 8.1 or later

## Installation

1. Download the extension and copy it to `ext/phpbbmodders/nationalflags/`, or clone it there:

   ```
   git clone https://github.com/phpbbmodders/nationalflags.git ext/phpbbmodders/nationalflags/
   ```

2. Enable **National Flags** in **ACP → Customise → Manage extensions**.
3. Choose the settings under **ACP → Extensions → National Flags**.

## Updating

1. Disable **National Flags** in **ACP → Customise → Manage extensions**.
2. Delete the extension's files from `ext/phpbbmodders/nationalflags/`, except the `flags/` directory.
3. Upload the new files to the same place.
4. Enable the extension again.

### Upgrading from `rmcgirr83/nationalflags`

This extension used to be installed as `rmcgirr83/nationalflags`. Your settings, flags and members' chosen flags carry over:

1. Disable the old **National Flags** extension in the ACP. Do **not** delete its data.
2. Upload this version to `ext/phpbbmodders/nationalflags/` and enable it. The old install's migration history and ACP module move to the new name automatically. Uploaded flag images move to `store/phpbbmodders_nationalflags/`, including those that older versions saved in the old extension's `flags/` folder. If an image cannot be moved, the admin log says which flag needs a new upload.
3. Delete the `ext/rmcgirr83/nationalflags/` folder and purge the board cache.

The `/flags/...` page addresses stay the same, so existing links keep working.

If you disable the old extension from the command line (`bin/phpbbcli.php`) instead of the ACP, run `bin/phpbbcli.php cache:purge` before enabling the new one; the command-line disable doesn't clear the cache.

## Country URLs

Member listings use country codes from unique flag image filenames, for example
`/flags/US`, `/flags/CA`, and `/flags/MX`. Codes are case-insensitive; `USA` also
opens the `US` flag unless a separate flag uses the `USA` code. Regional codes
such as `GB-ENG` are supported. Pagination keeps the country code in the URL.

Existing numeric URLs continue to work. Custom flags without a unique code
(two or three letters, optionally followed by a hyphen and two or three letters)
keep numeric URLs. Renaming a flag image can change its code URL; numeric links
remain tied to the stored flag ID. Board permissions still control access.

### Uploaded flag images

New ACP uploads are stored with unique filenames in `store/phpbbmodders_nationalflags/` and served through phpBB. Include this directory in board backups and preserve it during extension updates. The board’s `store/` directory must be writable to upload images.

Existing images in the extension’s `flags/` directory continue to work. Editing or deleting a flag never deletes these bundled or manually installed images. Managed uploads are removed only when no flag references them. Custom uploaded flags retain numeric member-list URLs.

## TODO

Ideas not yet built, practical and speculative alike: [`docs/TODO.md`](docs/TODO.md).

## Contributing

Contributions are welcome!

- **Bug reports**: [Open an issue](https://github.com/phpbbmodders/nationalflags/issues).
- **Everything else** (questions, feature requests, ideas, general discussion): [Use Discussions](https://github.com/orgs/phpbbmodders/discussions), or the [community forum](https://www.phpbbmodders.com/community/).
- Pull requests are welcome for bug fixes or discussed features.

## Acknowledgments

- Original extension by Rich McGirr ([RMcGirr83](https://github.com/rmcgirr83)).
- Code review, bug fixes, and documentation assisted by [Claude](https://www.anthropic.com/claude).

## License

This extension is licensed under the **GNU General Public License v2.0**.

See [license.txt](license.txt) for more information.
