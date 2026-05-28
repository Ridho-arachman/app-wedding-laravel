<?php

namespace App\Filament\Admin\Resources\Fittings\Pages;

use App\Filament\Admin\Resources\Fittings\FittingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFittings extends ListRecords
{
    protected static string $resource = FittingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
