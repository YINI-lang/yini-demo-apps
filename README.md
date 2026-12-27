# YINI Config Demo Apps

Try reading a YINI configuration file in Go, Python, PHP, JavaScript, or TypeScript. Each demo is a small, runnable example that uses an official YINI parser and gives you a starting point for your own app.

---

## Getting started

Pick a demo in a language you know. Its README walks you through what to install and which commands to run from the demo directory.

### Basic demos

Start here to load a `config.yini` file and print a few values. Try changing the app name in the config, then run the demo again to see your edit in the output.

- [Go](./go/basic/)
- [Python](./python/basic/)
- [PHP](./php/basic/)
- JavaScript ([CommonJS](./js-cjs/basic/), [ESM](./js-esm/basic/))
- TypeScript ([CommonJS](./ts-cjs/basic/), [ESM](./ts-esm/basic/))

### Medium demos

Explore a larger `settings.yini` file with nested sections, arrays, inline objects, and section names with spaces. The Go and PHP demos parse the same file in strict and lenient modes. Some JavaScript and TypeScript demos also show how to pass parser options and read metadata.

- [Go](./go/medium/)
- [Python](./python/medium/)
- [PHP](./php/medium/)
- JavaScript ([CommonJS](./js-cjs/medium/), [ESM](./js-esm/medium/))
- TypeScript ([CommonJS](./ts-cjs/medium/), [ESM](./ts-esm/medium/))

---

## Requirements and parser versions

| Language | What you need | Parser version |
| --- | --- | --- |
| Go | Go 1.22+ | [`yini-parser-go` v1.0.0-beta.1](https://github.com/YINI-lang/yini-parser-go) |
| Python | Python 3.10+ | [`yini-parser` 1.0.0rc2](https://pypi.org/project/yini-parser/1.0.0rc2/) |
| PHP | 64-bit PHP 8.3+ with `mbstring` and Composer | [`yini-lang/yini-parser-php` 0.1.0](https://packagist.org/packages/yini-lang/yini-parser-php) |
| JavaScript and TypeScript | Node.js 20+ | [`yini-parser` 2.0.0](https://www.npmjs.com/package/yini-parser/v/2.0.0) |

---

## What is YINI?

YINI is a human-readable format for configuration files and structured data. It groups related settings into sections, so values such as a server's host, port, and TLS settings are easy to find and edit. For syntax and format details, see the [YINI specification](https://github.com/YINI-lang/YINI-spec).

---

## Editing the examples

You can copy and adapt any of the examples. For syntax highlighting in `.yini` files, install the [YINI extension for VS Code](https://marketplace.visualstudio.com/items?itemName=yini-lang.yini-syntax-highlighting). For Notepad++ and editors that support TextMate grammars, see the [manual installation instructions](https://github.com/YINI-lang/yini-syntax-highlighting#usage).

---

^YINI ≡

- [YINI homepage](https://yini-lang.org/?utm_source=github&utm_campaign=yini_demos&utm_content=readme_footer&utm_medium=referral)
- [Go parser](https://github.com/YINI-lang/yini-parser-go)
- [Python parser](https://github.com/YINI-lang/yini-parser-python)
- [PHP parser](https://github.com/YINI-lang/yini-parser-php)
- [JavaScript and TypeScript parser](https://github.com/YINI-lang/yini-parser-typescript)
