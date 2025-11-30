<?php

namespace App\Filament\Resources\CityPageResource\Pages;

use App\Filament\Resources\CityPageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCityPage extends EditRecord
{
    protected static string $resource = CityPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
