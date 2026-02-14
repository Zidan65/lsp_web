<?php

namespace App\Filament\Resources\Pengaduans\Schemas;

use Filament\Schemas\Schema;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class PengaduanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            DatePicker::make('tgl_pengaduan')
                    ->required(),
                Select::make('id_kategori')
                    ->relationship('kategori','nama_kategori')
                    ->required(),
                TextInput::make('isi_laporan')
                    ->label('Laporan')
                    ->placeholder('Masukkan Laporan')
                    ->required(),
                FileUpload::make('foto')
                    ->label('Foto')
                    ->required()
                    ->disk('public'),
                Hidden::make('nama_siswa')
                    ->default(Filament::auth()->user()->name) // Optional: for display purposes
                    ->dehydrateStateUsing(fn ($state) => Filament::auth()->user()->name) // Ensures it saves auth user name
                    ->required(),
                Hidden::make('id_siswa')
                    ->default(Filament::auth()->user()->id) // Optional: for display purposes
                    ->dehydrateStateUsing(fn ($state) => Filament::auth()->user()->id) // Ensures it saves auth user name
                    ->required(),
            ]);
    }
}
