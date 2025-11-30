<?php

namespace App\Filament\Resources\FlightPackageResource\Pages;

use App\Filament\Resources\FlightPackageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFlightPackages extends ListRecords
{
    protected static string $resource = FlightPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
