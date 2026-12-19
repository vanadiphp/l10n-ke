<?php

declare(strict_types=1);

use Vanadi\Account\Models\Account;
use Vanadi\Account\Models\Company;
use Vanadi\Account\Models\Journal;
use Vanadi\Account\Models\Partner;
use Vanadi\Account\Models\Product;
use Vanadi\Account\Models\Tax;
use Vanadi\Account\Services\ChartInstaller;
use Vanadi\Account\Services\InvoiceFactory;
use Vanadi\Account\Services\PostMoveService;
use Vanadi\Account\Support\Money;
use Vanadi\L10nKe\Models\Branch;

it('installs kenya chart with VAT A–E and headquarters branch', function (): void {
    $company = Company::query()->create([
        'name' => 'Nairobi Traders',
        'currency' => 'KES',
    ]);

    app(ChartInstaller::class)->install($company, 'ke');
    $company->refresh();

    expect($company->chart_template)->toBe('ke')
        ->and($company->country_code)->toBe('KE')
        ->and($company->currency)->toBe('KES')
        ->and($company->etims_branch_id)->toBe('00');

    $codes = Tax::query()
        ->where('company_id', $company->id)
        ->where('type_tax_use', 'sale')
        ->pluck('external_code')
        ->sort()
        ->values()
        ->all();

    expect($codes)->toBe(['A', 'B', 'C', 'D', 'E']);

    $hq = Branch::query()->where('company_id', $company->id)->where('is_headquarters', true)->first();
    expect($hq)->not->toBeNull()
        ->and($hq->etims_bhf_id)->toBe('00');
});

it('reinstalls the kenya chart without duplicating accounts, taxes, or the headquarters branch', function (): void {
    $company = Company::query()->create([
        'name' => 'Nairobi Traders',
        'currency' => 'KES',
    ]);

    app(ChartInstaller::class)->install($company, 'ke');
    app(ChartInstaller::class)->install($company->fresh(), 'ke');

    expect(Account::query()->where('company_id', $company->id)->count())->toBe(7)
        ->and(Journal::query()->where('company_id', $company->id)->count())->toBe(4)
        ->and(Tax::query()->where('company_id', $company->id)->count())->toBe(6)
        ->and(Branch::query()->where('company_id', $company->id)->count())->toBe(1)
        ->and($company->fresh()->chart_template)->toBe('ke');
});

it('posts a KES invoice using VAT B (16%) from the kenya chart', function (): void {
    $company = Company::query()->create([
        'name' => 'Nairobi Traders',
        'currency' => 'KES',
    ]);
    app(ChartInstaller::class)->install($company, 'ke');
    $company->refresh();

    $company->forceFill(['kra_pin' => 'P051234567A'])->save();

    $partner = Partner::query()->create([
        'company_id' => $company->id,
        'name' => 'Buyer Ltd',
        'is_customer' => true,
    ]);
    $partner->forceFill(['kra_pin' => 'P051111111B', 'etims_branch_id' => '00'])->save();

    $product = Product::query()->create([
        'company_id' => $company->id,
        'name' => 'Service',
        'list_price' => '1000',
        'sale_tax_id' => $company->default_sale_tax_id,
        'income_account_id' => $company->income_account_id,
    ]);
    $product->forceFill([
        'etims_item_cd' => 'KE1NTXU0000001',
        'etims_item_cls_cd' => '5020230600',
        'etims_origin_country' => 'KE',
    ])->save();

    $posted = app(PostMoveService::class)->post(
        app(InvoiceFactory::class)->draft($company, $partner, [
            ['product' => $product, 'quantity' => 1, 'price_unit' => '1000'],
        ])
    );

    expect(Money::equals((string) $posted->amount_total, '1160'))->toBeTrue()
        ->and($company->defaultSaleTax?->external_code)->toBe('B')
        ->and(Money::equals((string) $company->defaultSaleTax->amount, '16'))->toBeTrue();
});

it('maps sale tax rates to KRA A–E codes', function (): void {
    $company = Company::query()->create(['name' => 'Nairobi Traders', 'currency' => 'KES']);
    app(ChartInstaller::class)->install($company, 'ke');

    $byCode = Tax::query()
        ->where('company_id', $company->id)
        ->where('type_tax_use', 'sale')
        ->get()
        ->keyBy('external_code');

    expect(Money::equals((string) $byCode['A']->amount, '0'))->toBeTrue()
        ->and(Money::equals((string) $byCode['B']->amount, '16'))->toBeTrue()
        ->and(Money::equals((string) $byCode['C']->amount, '0'))->toBeTrue()
        ->and(Money::equals((string) $byCode['D']->amount, '0'))->toBeTrue()
        ->and(Money::equals((string) $byCode['E']->amount, '8'))->toBeTrue();
});
