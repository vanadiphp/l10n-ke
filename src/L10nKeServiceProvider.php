<?php

declare(strict_types=1);

namespace Vanadi\L10nKe;

use Illuminate\Support\Facades\Event;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Vanadi\Account\Support\ChartTemplateRegistry;
use Vanadi\Filament\Events\RegisterVanadiModules;
use Vanadi\L10nKe\Charts\KeChartTemplate;
use Vanadi\L10nKe\Vanadi\L10nKeModule;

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

    public function packageRegistered(): void
    {
        if (class_exists(RegisterVanadiModules::class)) {
            Event::listen(
                RegisterVanadiModules::class,
                function (RegisterVanadiModules $event): void {
                    $event->registry->register(new L10nKeModule);
                },
            );
        }
    }

    public function packageBooted(): void
    {
        if ($this->app->bound(ChartTemplateRegistry::class)) {
            $this->app->make(ChartTemplateRegistry::class)
                ->register($this->app->make(KeChartTemplate::class));
        }
    }
}
