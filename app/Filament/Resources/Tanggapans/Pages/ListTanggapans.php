<?php

namespace App\Filament\Resources\Tanggapans\Pages;

use App\Filament\Resources\Tanggapans\TanggapanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTanggapans extends ListRecords
{
    protected static string $resource = TanggapanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
