<?php

namespace App\Filament\Resources\Tanggapans\Pages;

use App\Filament\Resources\Tanggapans\TanggapanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTanggapan extends ViewRecord
{
    protected static string $resource = TanggapanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
