# vanadiphp/l10n-ke

Vanadi **Kenya** localization for `vanadiphp/account`.

- Chart template code: `ke`
- VAT sale taxes with eTIMS `external_code` **A–E**
- Company / partner / product fiscal columns (KRA PIN, branch, item codes)
- Headquarters `Branch` (`etims_bhf_id = 00`)
- Filament: `L10nKePlugin` → Branches resource; KE fields appear on Account Company/Partner/Product forms when migrated

## Install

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

## Develop

```bash
cd ~/Projects/vanadiphp/l10n-ke
composer install
vendor/bin/pest
```

## License

MIT
