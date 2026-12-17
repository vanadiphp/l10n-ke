<?php

declare(strict_types=1);

use Vanadi\Account\Models\Company;
use Vanadi\Account\Services\ChartInstaller;
use Vanadi\Account\Support\ChartTemplateRegistry;
use Vanadi\L10nKe\Charts\KeChartTemplate;
use Vanadi\L10nKe\Models\Branch;

it('installs the kenya chart via installForCountry', function (): void {
    $company = Company::query()->create(['name' => 'KE Co', 'currency' => 'KES']);

    $installed = app(ChartInstaller::class)->installForCountry($company, 'KE');
    $installed->refresh();

    expect($installed->chart_template)->toBe('ke')
        ->and($installed->country_code)->toBe('KE');
});

it('registers the kenya chart template in the application registry', function (): void {
    $registry = app(ChartTemplateRegistry::class);

    expect($registry->get('ke'))->toBeInstanceOf(KeChartTemplate::class)
        ->and($registry->forCountry('ke')?->code())->toBe('ke');
});

it('persists additional branches after chart install', function (): void {
    $company = Company::query()->create(['name' => 'Branches Co', 'currency' => 'KES']);
    app(ChartInstaller::class)->install($company, 'ke');
    $company->refresh();

    $branch = Branch::query()->create([
        'company_id' => $company->id,
        'name' => 'Mombasa',
        'etims_bhf_id' => '01',
        'is_headquarters' => false,
    ]);

    $loaded = Branch::query()->where('company_id', $company->id)->orderBy('etims_bhf_id')->get();

    expect($loaded)->toHaveCount(2)
        ->and($branch->fresh()->name)->toBe('Mombasa')
        ->and($branch->company->is($company))->toBeTrue()
        ->and($loaded->pluck('etims_bhf_id')->all())->toBe(['00', '01']);
});
