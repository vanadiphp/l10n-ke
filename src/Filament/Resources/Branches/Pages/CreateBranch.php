<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Filament\Resources\Branches\Pages;

use Filament\Resources\Pages\CreateRecord;
use Vanadi\L10nKe\Filament\Resources\Branches\BranchResource;

class CreateBranch extends CreateRecord
{
    protected static string $resource = BranchResource::class;
}
