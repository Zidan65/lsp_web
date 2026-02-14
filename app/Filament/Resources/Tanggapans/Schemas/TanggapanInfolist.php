<?php

namespace App\Filament\Resources\Tanggapans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TanggapanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('pengaduan_id')
                    ->numeric(),
                TextEntry::make('tgl_tanggapan')
                    ->date(),
                TextEntry::make('tanggapan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('id_admin')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
