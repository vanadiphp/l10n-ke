<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Vanadi\Filament\Events\RegisterVanadiModules;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\L10nKe\L10nKePlugin;
use Vanadi\L10nKe\Vanadi\L10nKeModule;

it('describes the l10n-ke module for vanadiphp/filament', function (): void {
    $module = new L10nKeModule;

    expect($module->id())->toBe('l10n-ke')
        ->and($module->label())->toBe('Kenya Localization')
        ->and($module->dependsOn())->toBe(['account'])
        ->and($module->panels())->toBe([])
        ->and($module->pluginsFor('accounting'))->toHaveCount(1)
        ->and($module->pluginsFor('accounting')[0])->toBeInstanceOf(L10nKePlugin::class)
        ->and($module->pluginsFor('admin'))->toBe([])
        ->and($module->resources())->not->toBeEmpty();
});

it('registers L10nKeModule when RegisterVanadiModules is dispatched', function (): void {
    $registry = new ModuleRegistry;

    Event::dispatch(new RegisterVanadiModules($registry));

    expect($registry->has('l10n-ke'))->toBeTrue()
        ->and($registry->modules['l10n-ke'])->toBeInstanceOf(L10nKeModule::class);
});
