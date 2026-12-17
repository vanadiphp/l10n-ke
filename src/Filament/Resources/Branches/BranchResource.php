<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Filament\Resources\Branches;

use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;
use Vanadi\Filament\Support\NavigationGate;
use Vanadi\L10nKe\Filament\Resources\Branches\Pages\CreateBranch;
use Vanadi\L10nKe\Filament\Resources\Branches\Pages\EditBranch;
use Vanadi\L10nKe\Filament\Resources\Branches\Pages\ListBranches;
use Vanadi\L10nKe\Models\Branch;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Kenya';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function shouldRegisterNavigation(): bool
    {
        if (class_exists(NavigationGate::class)
            && ! NavigationGate::allows('l10n-ke')) {
            return false;
        }

        return parent::shouldRegisterNavigation();
    }

    public static function canAccess(): bool
    {
        if (class_exists(NavigationGate::class)
            && ! NavigationGate::allows('l10n-ke')) {
            return false;
        }

        return parent::canAccess();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('etims_bhf_id')->label('bhfId')->required()->maxLength(8)->default('00'),
            Toggle::make('is_headquarters')->label('Headquarters')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->weight('medium'),
                TextColumn::make('etims_bhf_id')->label('bhfId')->badge(),
                IconColumn::make('is_headquarters')->boolean()->label('HQ'),
            ])
            ->defaultSort('etims_bhf_id')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBranches::route('/'),
            'create' => CreateBranch::route('/create'),
            'edit' => EditBranch::route('/{record}/edit'),
        ];
    }
}
