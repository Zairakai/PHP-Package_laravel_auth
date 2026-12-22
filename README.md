<p align="center">
  <img src="https://gitlab.com/zairakai/php-packages/laravel-auth/-/raw/main/assets/banner.png" width="720" alt="Laravel Auth: authentication for Laravel with Fortify and Sanctum" style="display: block; width: 100%; max-width: 720px; margin: 0 auto;">
</p>

# Laravel Auth

[![Main][pipeline-main-badge]][pipeline-main-link]
[![Develop][pipeline-develop-badge]][pipeline-develop-link]
[![Coverage][coverage-badge]][coverage-link]

[![GitLab Release][gitlab-release-badge]][gitlab-release]
[![Packagist][packagist-badge]][packagist]
[![Docs][docs-badge]][docs]
[![Downloads][downloads-badge]][packagist]
[![License][license-badge]][license]

[![PHP][php-badge]][php]
[![Laravel][laravel-badge]][laravel]
[![Static Analysis][phpstan-badge]][phpstan]
[![Code Style][pint-badge]][pint]

Headless authentication bridge for Laravel applications: shared runtime for `laravel/fortify` and `laravel/sanctum`, with an email domain filter.

## Features

- **Fortify runtime**: one config file sets guard, prefix, home, middleware, limiters and the enabled features.
- **Sanctum**: stateful domains and guard for shared Blade and SPA sessions.
- **Responses**: JSON for requests that want JSON, a redirect from the config otherwise (login, logout, register, password reset, email verification, two-factor login).
- **Email domain filter**: the `PublicEmailDomain` validation rule refuses an address whose domain is invalid, is in the blocklist or cannot receive mail (no MX record: no mail server).
- **Lookalike domains**: a blocked domain keeps the form it was given, its normalized form and indicators of why it is blocked (Cyrillic or Greek characters, mixed alphabets, punycode), set by analysis or by hand. The indicators only describe: characters never block a domain by themselves.
- **Headless**: views, domain-specific redirects and the user model stay in each application.

## Documentation

The [documentation site][docs] has the guides (the requirements, the configuration, the email domain filter and the responses of the endpoints) and the reference of the classes, read from the source.

## Install

```bash
composer require zairakai/laravel-auth
php artisan migrate
```

## Development

See [CONTRIBUTING.md][contributing] for the workflow and the quality standards. `composer install` and `make install-hooks` set the package up.

```bash
make quality        # Pint, PHPStan and Markdownlint (with the rest of the gate)
make quality-fast   # Pint, PHPStan and Markdownlint
make quality-fix    # every automatic fix
make test           # PHPUnit
make test-ci        # PHPUnit with the coverage and the junit report (build/logs)
make bats           # the structure tests of the repository
make ci             # the whole gate: quality, tests and Bats
```

The configuration of each tool is in `config/dev-tools/`, one file per setting (PHPStan, Pint, PHPUnit, Rector, PHPInsights). The root holds only the thin `.markdownlint.json` and the `.markdownlintignore`. These files come from [laravel-dev-tools][dev-tools]: `make setup-check` tells which ones are late on the package (`make setup-update` publishes them again), and `make config-check` that no file sits where its tool does not read it.

## Statistics

<details>
<summary>Show the statistics</summary>

<p style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 8px; max-width: 888px; margin: 0 auto;">
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/projects/laravel-auth.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Statistics of laravel-auth" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-auth/activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Activity of laravel-auth" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-auth/punch-card.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Punch card of laravel-auth" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-auth/releases.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Releases of laravel-auth" />
</p>

</details>

## Getting Help

[![License][license-badge]][license]
[![Security Policy][security-badge]][security]
[![Issues][issues-badge]][issues]

**Made by [Zairakai][ecosystem]**

<!-- Reference Links -->
[pipeline-main-badge]: https://gitlab.com/zairakai/php-packages/laravel-auth/badges/main/pipeline.svg?ignore_skipped=true&key_text=Main
[pipeline-main-link]: https://gitlab.com/zairakai/php-packages/laravel-auth/commits/main
[pipeline-develop-badge]: https://gitlab.com/zairakai/php-packages/laravel-auth/badges/develop/pipeline.svg?ignore_skipped=true&key_text=Develop
[pipeline-develop-link]: https://gitlab.com/zairakai/php-packages/laravel-auth/commits/develop
[coverage-badge]: https://gitlab.com/zairakai/php-packages/laravel-auth/badges/main/coverage.svg
[coverage-link]: https://gitlab.com/zairakai/php-packages/laravel-auth/-/commits/main
[gitlab-release-badge]: https://img.shields.io/gitlab/v/release/zairakai/php-packages/laravel-auth?logo=gitlab
[gitlab-release]: https://gitlab.com/zairakai/php-packages/laravel-auth/-/releases
[packagist-badge]: https://img.shields.io/packagist/v/zairakai/laravel-auth
[packagist]: https://packagist.org/packages/zairakai/laravel-auth
[downloads-badge]: https://img.shields.io/packagist/dt/zairakai/laravel-auth
[license-badge]: https://img.shields.io/badge/license-MIT-blue.svg
[license]: ./LICENSE
[security-badge]: https://img.shields.io/badge/security-scanned-green.svg
[security]: ./SECURITY.md
[issues-badge]: https://img.shields.io/gitlab/issues/open-raw/zairakai%2Fphp-packages%2Flaravel-auth?logo=gitlab&label=Issues
[issues]: https://gitlab.com/zairakai/php-packages/laravel-auth/-/issues
[php-badge]: https://img.shields.io/badge/php-8.4-blue?logo=php
[php]: https://www.php.net
[laravel-badge]: https://img.shields.io/badge/Laravel-12%20%7C%2013-red?logo=laravel
[laravel]: https://laravel.com
[phpstan-badge]: https://img.shields.io/badge/static%20analysis-phpstan-5B2C6F.svg?logo=php
[phpstan]: https://phpstan.org
[pint-badge]: https://img.shields.io/badge/code%20style-pint-22C55E.svg
[pint]: https://laravel.com/docs/pint
[ecosystem]: https://gitlab.com/zairakai
[contributing]: ./CONTRIBUTING.md
[dev-tools]: https://gitlab.com/zairakai/php-packages/laravel-dev-tools
[docs]: https://laravel-auth-279d17.gitlab.io
[docs-badge]: https://img.shields.io/badge/docs-online-blue
