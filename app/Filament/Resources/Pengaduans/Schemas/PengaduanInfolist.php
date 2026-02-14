<?php

namespace App\Filament\Resources\Pengaduans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PengaduanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tgl_pengaduan')
                    ->date(),
                TextEntry::make('nis')
                    ->numeric(),
                TextEntry::make('id_kategori')
                    ->numeric(),
                TextEntry::make('isi_laporan')
                    ->columnSpanFull(),
                TextEntry::make('foto')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
