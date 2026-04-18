<?php

namespace App\Filament\Resources\LaboralResource\Pages;

use App\Filament\Resources\LaboralResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaborals extends ListRecords
{
    protected static string $resource = LaboralResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
