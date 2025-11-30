<?php

namespace App\Filament\Resources\CityPageResource\Pages;

use App\Filament\Resources\CityPageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCityPages extends ListRecords
{
    protected static string $resource = CityPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
