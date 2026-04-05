<?php

namespace App\Filament\Resources\Merks;

use App\Filament\Resources\Merks\Pages\CreateMerk;
use App\Filament\Resources\Merks\Pages\EditMerk;
use App\Filament\Resources\Merks\Pages\ListMerks;
use App\Filament\Resources\Merks\Pages\ViewMerk;
use App\Filament\Resources\Merks\Schemas\MerkForm;
use App\Filament\Resources\Merks\Schemas\MerkInfolist;
use App\Filament\Resources\Merks\Tables\MerksTable;
use App\Models\Merk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MerkResource extends Resource
{
    protected static ?string $model = Merk::class;
    protected static ?string $modelLabel = "Brand";
    protected static ?string $pluralModelLabel = "Brand";
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquare2Stack;
    protected static string|BackedEnum|null $activeNavigationIcon = 'heroicon-s-square-2-stack';
    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?string $recordTitleAttribute = 'name';


    public static function form(Schema $schema): Schema
    {
        return MerkForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MerkInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MerksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMerks::route('/'),
            // 'create' => CreateMerk::route('/create'),
            // 'view' => ViewMerk::route('/{record}'),
            // 'edit' => EditMerk::route('/{record}/edit'),
        ];
    }
}
