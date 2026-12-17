<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Vanadi;

use Vanadi\Filament\Contracts\VanadiModule;
use Vanadi\L10nKe\Filament\Resources\Branches\BranchResource;
use Vanadi\L10nKe\L10nKePlugin;

final class L10nKeModule implements VanadiModule
{
    public function id(): string
    {
        return 'l10n-ke';
    }

    public function label(): string
    {
        return 'Kenya Localization';
    }

    public function dependsOn(): array
    {
        return ['account'];
    }

    public function panels(): array
    {
        return [];
    }

    public function pluginsFor(string $panelId): array
    {
        if ($panelId !== 'accounting') {
            return [];
        }

        return [L10nKePlugin::make()];
    }

    public function resources(): array
    {
        return [
            BranchResource::class,
        ];
    }
}
