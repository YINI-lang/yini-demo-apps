# PHP Basic Demo

This directory contains a simple demo showing how to read a [YINI configuration file](./config.yini) with the [official PHP parser](https://github.com/YINI-lang/yini-parser-php).

The example in [main.php](./main.php) loads `config.yini` and prints selected application and server settings. It uses strict mode, which requires one top-level section and an `/END` line at the end of the file.

## Usage

Run all commands below from this demo directory. You need Composer and 64-bit PHP 8.3 or newer. The parser needs the `mbstring` extension, and Composer needs `openssl` for HTTPS downloads.

### Windows setup

Run `php --ini` to find the configuration file used by PHP. If the loaded configuration file is `(none)`, copy `php.ini-development` to `php.ini` in your PHP installation directory.

In `php.ini`, set `extension_dir` to the full path of your PHP installation's `ext` directory. Enable `extension=openssl` and `extension=mbstring` by removing the leading `;` from each line. Run `php -m` and check that both `openssl` and `mbstring` are listed. For more details, see the [PHP guide to installing extensions on Windows](https://www.php.net/manual/en/install.pecl.windows.php).

### Installation

```bash
composer install
```

The demo pins `yini-lang/yini-parser-php` to version `0.1.0`. Composer downloads this version from [Packagist](https://packagist.org/packages/yini-lang/yini-parser-php).

### Run the Example

```bash
php main.php
```

The script prints the `Application` and `Server` settings, including the app name `Demo App`, the feature list `search, logs, export`, and the server address `localhost` on port `8080`.

---

[YINI Homepage](https://yini-lang.org/?utm_source=github&utm_campaign=yini_demos&utm_content=sub_readme_footer&utm_medium=referral)
