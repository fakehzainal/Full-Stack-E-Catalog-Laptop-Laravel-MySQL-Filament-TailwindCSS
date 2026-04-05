<?php

namespace App\Filament\Resources\Merks\Pages;

use App\Filament\Resources\Merks\MerkResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMerk extends ViewRecord
{
    protected static string $resource = MerkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
