<?php

namespace App\Filament\Resources\Laptops;

use App\Filament\Resources\Laptops\Pages\CreateLaptop;
use App\Filament\Resources\Laptops\Pages\EditLaptop;
use App\Filament\Resources\Laptops\Pages\ListLaptops;
use App\Filament\Resources\Laptops\Pages\ViewLaptop;
use App\Filament\Resources\Laptops\Schemas\LaptopForm;
use App\Filament\Resources\Laptops\Schemas\LaptopInfolist;
use App\Filament\Resources\Laptops\Tables\LaptopsTable;
use App\Models\Laptop;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Widgets\StatsOverviewWidget\Stat;
use UnitEnum;

class LaptopResource extends Resource
{
    protected static ?string $model = Laptop::class;
    protected static ?string $modelLabel = "Laptop";
    protected static ?string $pluralModelLabel = "Laptop";
    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;
    protected static string|BackedEnum|null $activeNavigationIcon = 'heroicon-s-computer-desktop';
    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return LaptopForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LaptopInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LaptopsTable::configure($table);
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
            'index' => ListLaptops::route('/'),
            'create' => CreateLaptop::route('/create'),
            'view' => ViewLaptop::route('/{record}'),
            'edit' => EditLaptop::route('/{record}/edit'),
        ];
    }
}
