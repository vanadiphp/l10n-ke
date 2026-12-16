<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Filament\Resources\Branches\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Vanadi\L10nKe\Filament\Resources\Branches\BranchResource;

class EditBranch extends EditRecord
{
    protected static string $resource = BranchResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
