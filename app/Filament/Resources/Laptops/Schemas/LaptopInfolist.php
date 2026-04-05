<?php

namespace App\Filament\Resources\Laptops\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LaptopInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Image')
                            ->schema([
                                ImageEntry::make('image')
                                    ->disk('public')
                                    ->imageHeight(180)
                                    ->hiddenLabel()
                                    ->alignCenter(),
                            ]),
                        Section::make('Laptop Type')
                            ->schema([
                                TextEntry::make('merk.name')
                                    ->label('Merk')
                                    ->separator(','),
                                TextEntry::make('kategori.name')
                                    ->label('Kategori'),
                                TextEntry::make('name'),
                                TextEntry::make('slug'),
                                TextEntry::make('price')
                                    ->money('IDR'),


                            ])
                    ])
                    ->columnSpan(1),
                Group::make()
                    ->schema([
                        Section::make('Laptop Information')
                            ->schema([
                                TextEntry::make('description')
                                    ->placeholder('-')
                                    ->columnSpanFull(),
                                TextEntry::make('is_active')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive')
                                    ->color(fn(bool $state): string => $state ? 'success' : 'danger'),
                                TextEntry::make('stock')
                                    ->numeric(),
                            ])->columns(2),
                        Section::make('Laptop Specification')
                            ->schema([
                                TextEntry::make('processor'),
                                TextEntry::make('ram')
                                    ->numeric(),
                                TextEntry::make('storage'),
                                TextEntry::make('display')
                                    ->placeholder('-'),
                                TextEntry::make('graphics')
                                    ->placeholder('-'),

                            ]),

                    ])->columnSpan(2),
            ])->columns(3);
    }
}
