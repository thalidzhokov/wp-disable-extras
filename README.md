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

### What it turns off

Checked options disable a feature. Defaults match what the theme used to turn off. Settings: **Settings → Disable Extras**.

Groups: WordPress core, Yoast SEO, Redis Object Cache, EmbedPress, WPForms, WP Mail SMTP. A third-party group applies only when that plugin is active. Options that map to a `wp-config.php` constant stay locked when that constant is already defined.

### Installation

1. Copy the plugin to `wp-content/plugins/disable-extras`
2. Activate **Disable Extras**
3. Open **Settings → Disable Extras**

Or clone:

```bash
git clone https://github.com/thalidzhokov/disable-extras.git wp-content/plugins/disable-extras
```

### Tests

```bash
docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/tests/run.php
```

See [tests/README.md](tests/README.md).

### Release zip

Build a WordPress.org-ready archive (no `.git`, no `tests/`, no `bin/`):

```bash
php bin/build-zip.php
```

Output: `releases/disable-extras-{version}.zip` (folder root inside the zip is `disable-extras/`).

Upload that zip on https://wordpress.org/plugins/developers/add/

### Plugin Check

```bash
wp plugin check disable-extras --exclude-directories=bin,tests,releases --exclude-files=.gitignore,.distignore
```

### License

GPLv2 or later. See `license.txt`.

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

### Что отключает

Галочка отключает функцию. Значения по умолчанию совпадают с тем, что раньше выключала тема. Настройки: **Настройки → Disable Extras**.

Группы: ядро WordPress, Yoast SEO, Redis Object Cache, EmbedPress, WPForms, WP Mail SMTP. Чужая группа применяется, только если этот плагин активен. Опция, которая совпадает с константой в `wp-config.php`, остаётся заблокированной, если константа уже задана.

### Установка

1. Скопировать плагин в `wp-content/plugins/disable-extras`
2. Активировать **Disable Extras**
3. Открыть **Настройки → Disable Extras**

Или клон:

```bash
git clone https://github.com/thalidzhokov/disable-extras.git wp-content/plugins/disable-extras
```

### Тесты

```bash
docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/tests/run.php
```

См. [tests/README.md](tests/README.md).

### Релизный zip

Сборка архива для wordpress.org (без `.git`, без `tests/`, без `bin/`):

```bash
php bin/build-zip.php
```

Результат: `releases/disable-extras-{version}.zip` (внутри корень папки `disable-extras/`).

Этот zip загружают на https://ru.wordpress.org/plugins/developers/add/

### Plugin Check

```bash
wp plugin check disable-extras --exclude-directories=bin,tests,releases --exclude-files=.gitignore,.distignore
```

### Лицензия

GPLv2 или позднее. См. `license.txt`.
