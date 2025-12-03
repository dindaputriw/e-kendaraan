<?php

namespace App\Filament\Resources\SipArsips\Pages;

use App\Filament\Resources\SipArsips\SipArsipResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSipArsips extends ListRecords
{
    protected static string $resource = SipArsipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
