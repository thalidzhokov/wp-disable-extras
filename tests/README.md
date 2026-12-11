# Disable Extras — functional tests

[English](#english) · [Русский](#русский)

---

## English

Functional tests run against a live WordPress install: option merge, the settings catalog, and the emoji switch.

### How to run

From the project root (Docker):

```bash
docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/tests/run.php
```

Requirements: running stack, database access. The runner activates Disable Extras when it is inactive.

Exit code: `0` — all passed, `1` — failures.

Tests use the same database as the local site. Do not run them on production. The saved option is restored after each case.

---

## Русский

Проверяют поведение плагина на живом WordPress: слияние опций, каталог настроек и переключатель emoji.

### Запуск

Из корня проекта (Docker):

```bash
docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/tests/run.php
```

Нужны поднятый стек и доступ к БД. Если плагин выключен, запуск его активирует.

Код выхода: `0` — все тесты зелёные, `1` — есть ошибки.

Тесты пишут в ту же базу, что и локальный сайт. На проде не запускать. Сохранённая опция после каждого набора возвращается как была.
