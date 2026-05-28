<?php

namespace App\Filament\Admin\Resources\Fittings\Pages;

use App\Filament\Admin\Resources\Fittings\FittingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitting extends EditRecord
{
    protected static string $resource = FittingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
