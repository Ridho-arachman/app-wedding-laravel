<?php

namespace App\Filament\Admin\Resources\Orders\Pages;

use App\Filament\Admin\Resources\Orders\OrderResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getFormActions(): array
    {
        return [];
    }



    protected function getHeaderActions(): array
    {
        return [
            $this->getSaveFormAction(),
            $this->getCancelFormAction(),
            DeleteAction::make(),
        ];
    }
    protected function getListeners(): array
    {
        return [
            'refresh-payment-summary' => '$refresh',
        ];
    }
}
