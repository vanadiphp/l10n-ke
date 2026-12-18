<?php

declare(strict_types=1);

use Filament\Panel;
use Vanadi\L10nKe\Charts\KeChartTemplate;
use Vanadi\L10nKe\L10nKePlugin;

it('exposes a stable filament plugin id', function (): void {
    expect(L10nKePlugin::make()->getId())->toBe('vanadi-l10n-ke');
});

it('registers branch resources on the filament panel', function (): void {
    $panel = Mockery::mock(Panel::class);
    $panel->shouldReceive('navigationGroups')->once()->andReturnSelf();
    $panel->shouldReceive('resources')->once()->andReturnSelf();

    L10nKePlugin::make()->register($panel);
    L10nKePlugin::make()->boot($panel);

    expect(true)->toBeTrue();
});

it('exposes the kenya chart display name', function (): void {
    expect((new KeChartTemplate)->name())->toBe('Kenya');
});
