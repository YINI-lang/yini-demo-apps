# PHP Medium Demo

This directory contains a medium-sized demo showing how to read a [YINI configuration file](./settings.yini) with the [official PHP parser](https://github.com/YINI-lang/yini-parser-php).

The example in [main.php](./main.php) reads nested sections, arrays, an inline object, and a section with a space in its name. It parses the file in default lenient mode and strict mode, then prints selected values and formatted JSON. [out.txt](./out.txt) contains sample output.

Strict mode requires one top-level section and an `/END` terminator, both present in `settings.yini`.

## Usage

Run all commands below from this demo directory. You need Composer and 64-bit PHP 8.3 or newer. The parser needs the `mbstring` extension, and Composer needs `openssl` for HTTPS downloads. See the [PHP basic demo's Windows setup instructions](../basic/README.md#windows-setup) if you need to enable these extensions.

### Installation

The parser is pinned to `yini-lang/yini-parser-php` version `0.1.0` in `composer.json` and `composer.lock`.

```bash
composer install
```

### Run the Example

```bash
php main.php
```

---

[YINI Homepage](https://yini-lang.org/?utm_source=github&utm_campaign=yini_demos&utm_content=sub_readme_footer&utm_medium=referral)
