<?php

namespace App\Filament\Resources\Tanggapans\Schemas;

use Dom\Text;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TanggapanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pengaduan_id')
                    ->relationship('pengaduan','tgl_pengaduan')
                    ->required(),
                DatePicker::make('tgl_tanggapan')
                    ->required(),
                TextInput::make('tanggapan')
                    ->placeholder('Masukkan Tanggapan')
                    ->nullable(),
                Select::make('status')
                    ->options(['Menunggu' => 'Menunggu', 'Proses' => 'Proses', 'Selesai' => 'Selesai'])
                    ->default('Menunggu')
                    ->required(),
            ]);
    }
}
