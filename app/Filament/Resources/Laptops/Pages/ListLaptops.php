<?php

namespace App\Filament\Resources\Laptops\Pages;

use App\Filament\Resources\Laptops\LaptopResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListLaptops extends ListRecords
{
    protected static string $resource = LaptopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            null => Tab::make('All'),
            'Asus' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Asus'))),
            'Lenovo' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Lenovo'))),
            'Acer' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Acer'))),
            'HP' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'HP'))),
            'MSI' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'MSI'))),
            'Apple' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Apple'))),
            'Asus ROG' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Asus ROG'))),
            'Dell' => Tab::make()->query(fn($query) => $query->whereHas('merk', fn($query) => $query->where('name', 'Dell'))),
        ];
    }
}
