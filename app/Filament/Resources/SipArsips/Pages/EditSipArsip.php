<?php

namespace App\Filament\Resources\SipArsips\Pages;

use App\Filament\Resources\SipArsips\SipArsipResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSipArsip extends EditRecord
{
    protected static string $resource = SipArsipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
