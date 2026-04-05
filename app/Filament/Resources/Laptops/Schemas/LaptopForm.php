<?php

namespace App\Filament\Resources\Laptops\Schemas;

use App\Models\Kategori;
use App\Models\Merk;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LaptopForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([

                        Fieldset::make("Laptop Information")
                            ->schema([
                                RichEditor::make('description')
                                    ->extraAttributes(['style' => 'min-height: 200px'])
                                    ->columnSpanFull(),
                            ]),
                        Fieldset::make("Laptop Specification")
                            ->schema([
                                TextInput::make('processor')
                                    ->required(),
                                TextInput::make('ram')
                                    ->required()
                                    ->minValue(0)
                                    ->rules(['min:0'])
                                    ->numeric(),
                                TextInput::make('storage')
                                    ->required(),
                                TextInput::make('display'),
                                TextInput::make('graphics'),

                                TextInput::make('stock')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->rules(['min:0'])
                                    ->default(0),
                                Toggle::make('is_active')
                                    ->label('Status')
                                    ->required(),
                            ])
                    ])
                    ->columnSpan(2),
                Group::make()
                    ->schema([
                        Fieldset::make("Image")
                            ->schema([
                                FileUpload::make('image')
                                    ->columnSpanFull()
                                    ->hiddenLabel()
                                    ->directory('Laptops')
                                    ->disk('public')
                                    ->image(),
                            ]),
                        Fieldset::make('Laptop Type')
                            ->schema([
                                Select::make('merk_id')
                                    ->relationship('merk', 'name')
                                    ->options(Merk::where('is_active', true)->pluck('name', 'id'))
                                    ->required(),
                                Select::make('kategori_id')
                                    ->relationship('kategori', 'name')
                                    ->options(Kategori::where('is_active', true)->pluck('name', 'id'))
                                    ->required(),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                TextInput::make('slug')
                                    ->required(),
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->rules(['min:0'])
                                    ->prefix('IDR'),
                            ])->columns(1),
                    ])
                    ->columnSpan(1),
            ])->columns(3);
    }
}
