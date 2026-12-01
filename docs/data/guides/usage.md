---
title: Usage
description: The email domain filter, with examples, and the responses of the auth endpoints.
sidebar:
  order: 2
---

## Email domain filter

The `PublicEmailDomain` validation rule refuses an address whose domain is invalid, is blocked or cannot receive mail. It only runs for a context set to `true` in `email_filter.apply_to`: `registration` and `email_update` are on by default, `login` is off, and any other name is off until you add it.

```php
$request->validate([
    'email' => ['required', 'email', app(PublicEmailDomain::class, ['context' => 'registration'])],
]);
```

### Examples of the email filter

```php
use Zairakai\LaravelAuth\Models\BlockedEmailDomain;
use Zairakai\LaravelAuth\Rules\PublicEmailDomain;

// In a validation, with the context it applies to
$request->validate([
    'email' => ['required', 'email', app(PublicEmailDomain::class, ['context' => 'email_update'])],
]);

// Block a domain: the domain is stored as given, with its lowercase form
BlockedEmailDomain::query()->create(['domain' => 'Mailinator.com']);

// A lookalike domain (here a Cyrillic "а" in gmail): the analysis sets the indicators by itself
$blocked = BlockedEmailDomain::query()->create(['domain' => "gm\u{0430}il.com"]);
$blocked->indicators;       // ['non_ascii', 'cyrillic_characters', 'mixed_scripts']
$blocked->indicator_labels; // the same, translated

// Indicators chosen by hand are kept next to the detected ones
BlockedEmailDomain::query()->create(['domain' => 'spam.example', 'indicators' => ['spam']]);
```

The validation fails with one of these reasons:

| Reason | Meaning |
| --- | --- |
| `invalid_email_domain` | the address has no usable domain |
| `unresolvable_email_domain` | the domain has none of the records of `dns_record_types`, `MX` by default (`check_dns`) |
| `blocked_email_domain` | the domain is in the blocklist (`check_blocklist`) |

A domain is accepted when it is not in the blocklist **and** it can receive mail: it has a mail server (an `MX` record, and not a null MX that says the domain takes no mail). Its characters do not matter: an international or lookalike domain that exists, has a mail server and is not blocked is valid. RFC 5321 also lets a domain without MX receive mail on its `A` or `AAAA` record, but a parked domain has them without any mail server, so `dns_record_types` is `['MX']` by default: add `'A'` and `'AAAA'` to accept those.

The blocklist is read first, from the cache, and the DNS only for a domain that is not blocked. The whole blocklist is one cache entry (`email_filter.cache_prefix` followed by `all`), kept for `email_filter.cache_ttl` seconds: this suits a list of up to a few thousand domains. Creating, renaming and deleting a `BlockedEmailDomain` rebuilds the entry. A bulk query (`BlockedEmailDomain::query()->delete()`, `insert()`, `upsert()`) fires no model event: call `resolve(BlockedEmailDomainRepository::class)->refresh()` afterwards, which clears the entry and fills it again from the table.

A blocked domain has three columns: `domain` (as given), `normalized_domain` (lowercase and in ASCII, that is punycode, unique, the one that is compared) and `indicators` (why it is blocked). Indicators set by analysis:

| Indicator | Detected when |
| --- | --- |
| `non_ascii` | the domain has a character outside ASCII |
| `cyrillic_characters` | the domain has a Cyrillic letter |
| `greek_characters` | the domain has a Greek letter |
| `mixed_scripts` | one label mixes alphabets (a Cyrillic "а" in a Latin `gmail`) |
| `punycode` | a label starts with `xn--` |

Any other key is a manual indicator (`phishing`, `spam`, `disposable` and `lookalike` have a translation). The labels are in `laravel-auth::indicators`: publish the translations with the `zairakai-translations` tag to change or add a language. A domain in Unicode, in capitals or in punycode gives the same normalized form, and so the same answer from the blocklist and from the DNS check.

## Responses of the auth endpoints

A request that wants JSON gets the JSON answer, any other request is redirected to the target of the `redirects` key.

| Response | JSON | Redirect (`redirects` key) |
| --- | --- | --- |
| Login | `200`, `{"two_factor": false, "intended": ...}` | `login`, to the intended URL first |
| Logout | `204` | `logout` (`/` by default) |
| Register | `201` | `register`, to the intended URL first |
| Two-factor login | `204` | `login`, to the intended URL first |
| Email verification | `204` | `email-verification`, with `?verified=1` |
| Password reset | `200`, `{"message": ...}` | `password-reset`, with the status in the session |
