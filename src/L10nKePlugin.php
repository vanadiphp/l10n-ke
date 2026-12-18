<?php

declare(strict_types=1);

namespace Vanadi\L10nKe;

use Filament\Contracts\Plugin;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Vanadi\L10nKe\Filament\Resources\Branches\BranchResource;

class L10nKePlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'vanadi-l10n-ke';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->navigationGroups([
                NavigationGroup::make('Kenya')->icon(Heroicon::OutlinedMapPin),
            ])
            ->resources([
                BranchResource::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
