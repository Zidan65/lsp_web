<?php

namespace App\Filament\Resources\Tanggapans\Pages;

use App\Filament\Resources\Tanggapans\TanggapanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTanggapan extends EditRecord
{
    protected static string $resource = TanggapanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

     public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
