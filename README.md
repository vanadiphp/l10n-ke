# Vanadi l10n-ke

Kenya localization for [`vanadiphp/account`](https://github.com/vanadiphp/account): chart template `ke`, VAT **A–E**, KRA PIN/branch fields, HQ branch.

[![CI](https://img.shields.io/github/actions/workflow/status/vanadiphp/l10n-ke/ci.yml?branch=main&label=CI&style=for-the-badge&logo=github&labelColor=1e2340)](https://github.com/vanadiphp/l10n-ke/actions/workflows/ci.yml)
[![Coverage](https://img.shields.io/badge/coverage-100%25%20domain-brightgreen?style=for-the-badge&labelColor=1e2340)](https://github.com/vanadiphp/l10n-ke/actions/workflows/ci.yml)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white&labelColor=1e2340)](composer.json)
[![License: MIT](https://img.shields.io/badge/license-MIT-5b5bf0?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=1e2340)](LICENSE.md)

![Vanadi l10n-ke](docs/images/thumbnail.jpg)

## Requirements

- PHP ^8.3
- `vanadiphp/account` (path or VCS)

## Installation

```bash
composer require vanadiphp/l10n-ke
php artisan migrate
```

```php
use Vanadi\Account\Services\ChartInstaller;

app(ChartInstaller::class)->install($company, 'ke');
// or
app(ChartInstaller::class)->installForCountry($company, 'KE');
```

### VAT A–E (KRA)

| Code | Meaning | Rate |
|------|---------|------|
| A | Exempt | 0% |
| B | Standard | 16% |
| C | Zero-rated | 0% |
| D | Non-VAT | 0% |
| E | Special | 8% |

Filament: `L10nKePlugin` → Branches under nav group Kenya.

## CI note

Private sibling checkout of `vanadiphp/account` requires org secret **`GH_PAT`** with `contents:read` on that repository.

## Testing

```bash
vendor/bin/pest
vendor/bin/pint --test
```

Domain `src/` (excluding Filament) must stay at **100%** line coverage in CI.

## Security

See [SECURITY.md](SECURITY.md).

## License

MIT

## Funding

[GitHub Sponsors](https://github.com/sponsors/coolsam726)
