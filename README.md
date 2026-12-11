# Disable Extras

WordPress plugin: disable extras in WordPress core, Yoast SEO, Redis Object Cache, EmbedPress, WPForms, and WP Mail SMTP.

**Repository:** https://github.com/thalidzhokov/disable-extras  
**Author:** Albert Thalidzhokov  
**Requires:** WordPress 6.0+, PHP 8.0+

[English](#english) · [Русский](#русский)

---

## English

### Nested repository

This directory is its own Git repository and also lives inside the site repository. The site repository stores the plugin files as normal files. The plugin `.git` stays.

The site `.gitignore` ignores this plugin's `.git/`, `.gitignore`, `.gitattributes`, `bin/`, `tests/`, and `releases/`.

The first time the plugin files are not yet in the site index, add them from the site repository root like this. `git add` of this directory while `.git` is in place stores one gitlink (mode 160000) and does not store the file contents.

```bash
mv wordpress/wp-content/plugins/disable-extras/.git /tmp/disable-extras-dotgit
git add -- wordpress/wp-content/plugins/disable-extras
mv /tmp/disable-extras-dotgit wordpress/wp-content/plugins/disable-extras/.git
```

On Windows PowerShell, use `Move-Item` and `$env:TEMP\disable-extras-dotgit` instead of `mv` and `/tmp/disable-extras-dotgit`.

Later commits of files already in the site index keep `.git` in place.

---

## Русский

### Вложенный репозиторий

Эта папка — отдельный git-репозиторий и одновременно часть репозитория сайта. Репозиторий сайта хранит файлы плагина как обычные файлы. `.git` плагина остаётся.

В `.gitignore` сайта игнорируются `.git/`, `.gitignore`, `.gitattributes`, `bin/`, `tests/` и `releases/` этого плагина.

Первый раз, когда файлов ещё нет в индексе сайта, их добавляют из корня репозитория сайта так. `git add` этого каталога при лежащем на месте `.git` записывает одну ссылку (режим 160000) и не сохраняет содержимое файлов.

```bash
mv wordpress/wp-content/plugins/disable-extras/.git /tmp/disable-extras-dotgit
git add -- wordpress/wp-content/plugins/disable-extras
mv /tmp/disable-extras-dotgit wordpress/wp-content/plugins/disable-extras/.git
```

В Windows PowerShell вместо `mv` и `/tmp/disable-extras-dotgit` — `Move-Item` и `$env:TEMP\disable-extras-dotgit`.

Следующие коммиты файлов, которые уже есть в индексе сайта, делают с `.git` на месте.
