<?php

declare(strict_types=1);

namespace Vanadi\L10nKe;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Vanadi\Account\Support\ChartTemplateRegistry;
use Vanadi\L10nKe\Charts\KeChartTemplate;

class L10nKeServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('vanadi-l10n-ke')
            ->hasConfigFile('vanadi-l10n-ke')
            ->discoversMigrations()
            ->runsMigrations();
    }

    public function packageBooted(): void
    {
        if ($this->app->bound(ChartTemplateRegistry::class)) {
            $this->app->make(ChartTemplateRegistry::class)
                ->register($this->app->make(KeChartTemplate::class));
        }
    }
}
