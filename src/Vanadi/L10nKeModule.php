<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Vanadi;

use Vanadi\Account\Vanadi\AccountModule;
use Vanadi\L10nKe\Filament\Resources\Branches\BranchResource;
use Vanadi\L10nKe\L10nKePlugin;

/** @see AccountModule */
final class L10nKeModule
{
    public function id(): string
    {
        return 'l10n-ke';
    }

    public function label(): string
    {
        return 'Kenya Localization';
    }

    public function description(): string
    {
        return 'Kenya chart template, branches, and country-specific accounting defaults.';
    }

    public function icon(): string
    {
        return 'heroicon-o-map-pin';
    }

    public function color(): string
    {
        return '#0D9488';
    }

    /**
     * @return list<string>
     */
    public function dependsOn(): array
    {
        return ['account'];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function panels(): array
    {
        return [];
    }

    /**
     * @return list<object>
     */
    public function pluginsFor(string $panelId): array
    {
        if ($panelId !== 'accounting') {
            return [];
        }

        return [L10nKePlugin::make()];
    }

    /**
     * @return list<class-string>
     */
    public function resources(): array
    {
        return [
            BranchResource::class,
        ];
    }
}
