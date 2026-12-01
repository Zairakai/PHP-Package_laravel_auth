---
title: Getting started
description: The requirements, the installation, the configuration and the environment variables of the package.
sidebar:
  order: 1
---

## Requirements

PHP 8.4 or higher, Laravel 12 or 13, `laravel/fortify` and `laravel/sanctum`.

The `intl` PHP extension is strongly recommended: the email filter uses it to read international domains (UTS #46). Without it a built-in punycode encoder takes over, which encodes the labels but applies no mapping and is not infallible.

## Install

```bash
composer require zairakai/laravel-auth
php artisan migrate
```

The migration creates the `blocked_email_domains` table of the filter and loads by itself. Three tags publish what the application may want to own:

```bash
php artisan vendor:publish --tag=zairakai-config
php artisan vendor:publish --tag=zairakai-migrations
php artisan vendor:publish --tag=zairakai-translations
```

The published migration keeps the file name of the package, so `--force` publishes it again over the same file when the package changes it. Once it is published, set `load_migrations` to `false` (or `ZAIRAKAI_AUTH_LOAD_MIGRATIONS=false`), otherwise the table is created twice.

## Configuration

The package has one config file, `config/laravel-auth.php`.

| Key | Role |
| --- | --- |
| `fortify` | shared Fortify runtime settings |
| `features` | enabled Fortify features, with the options of two-factor authentication |
| `sanctum` | stateful domains (`SANCTUM_STATEFUL_DOMAINS`) and guard |
| `redirects` | redirect targets for HTML requests |
| `email_filter` | the filter: `enabled`, `check_dns`, `dns_record_types`, `check_blocklist`, cache and `apply_to` |
| `configure_runtime` | `true` by default: the package writes `fortify.*` and `sanctum.*` from `fortify`, `features`, `redirects` and `sanctum`. Set it to `false` to keep the settings of the application as they are |
| `load_migrations` | `true` by default: the package loads its migration. Set it to `false` when the migration is published |

## Environment variables

| Variable | Default | Config key |
| --- | --- | --- |
| `ZAIRAKAI_AUTH_CONFIGURE_RUNTIME` | `true` | `configure_runtime` |
| `ZAIRAKAI_AUTH_LOAD_MIGRATIONS` | `true` | `load_migrations` |
| `ZAIRAKAI_AUTH_GUARD` | `web` | `fortify.guard` |
| `ZAIRAKAI_AUTH_PASSWORDS` | `users` | `fortify.passwords` |
| `ZAIRAKAI_AUTH_PREFIX` | empty | `fortify.prefix` |
| `ZAIRAKAI_AUTH_DOMAIN` | none | `fortify.domain` |
| `ZAIRAKAI_AUTH_HOME` | `/dashboard` | `fortify.home` |
| `ZAIRAKAI_AUTH_VIEWS` | `false` | `fortify.views` |
| `ZAIRAKAI_AUTH_MIDDLEWARE` | `auth` | `fortify.auth_middleware` |
| `ZAIRAKAI_AUTH_LOWERCASE_USERNAMES` | `true` | `fortify.lowercase_usernames` |
| `ZAIRAKAI_AUTH_LOGIN_LIMITER` | `login` | `fortify.limiters.login` |
| `ZAIRAKAI_AUTH_TWO_FACTOR_LIMITER` | `two-factor` | `fortify.limiters.two-factor` |
| `ZAIRAKAI_AUTH_USERNAME` | `email` | `fortify.username` |
| `ZAIRAKAI_AUTH_EMAIL` | `email` | `fortify.email` |
| `SANCTUM_STATEFUL_DOMAINS` | `localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1` | `sanctum.stateful` |
| `ZAIRAKAI_AUTH_LOGIN_REDIRECT` | `/dashboard` | `redirects.login` |
| `ZAIRAKAI_AUTH_LOGOUT_REDIRECT` | `/` | `redirects.logout` |
| `ZAIRAKAI_AUTH_REGISTER_REDIRECT` | `/dashboard` | `redirects.register` |
| `ZAIRAKAI_AUTH_PASSWORD_RESET_REDIRECT` | `/login` | `redirects.password-reset` |
| `ZAIRAKAI_AUTH_VERIFY_EMAIL_REDIRECT` | `/dashboard` | `redirects.email-verification` |
| `ZAIRAKAI_AUTH_EMAIL_FILTER_ENABLED` | `true` | `email_filter.enabled` |
| `ZAIRAKAI_AUTH_EMAIL_FILTER_CHECK_DNS` | `true` | `email_filter.check_dns` |
| `ZAIRAKAI_AUTH_EMAIL_FILTER_CHECK_BLOCKLIST` | `true` | `email_filter.check_blocklist` |
| `ZAIRAKAI_AUTH_EMAIL_FILTER_CACHE_TTL` | `86400` | `email_filter.cache_ttl` |
| `ZAIRAKAI_AUTH_EMAIL_FILTER_CACHE_PREFIX` | `laravel-auth:blocked-email-domain:` | `email_filter.cache_prefix` |
