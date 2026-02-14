<?php

namespace App\Filament\Resources\Tanggapans\Pages;

use App\Filament\Resources\Tanggapans\TanggapanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTanggapan extends CreateRecord
{
    protected static string $resource = TanggapanResource::class;

     public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
