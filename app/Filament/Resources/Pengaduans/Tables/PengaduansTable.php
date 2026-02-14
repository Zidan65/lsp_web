<?php

namespace App\Filament\Resources\Pengaduans\Tables;

use Dom\Text;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class PengaduansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->label('No'),
                TextColumn::make('nama_siswa')
                    ->label('Nama Siswa')
                    ->searchable(),
                TextColumn::make('tgl_pengaduan')
                    ->label('Tanggal Pengaduan')
                    ->date(),
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->width(50)
                    ->height(50)
                    ->square()
                    ->searchable(),
                TextColumn::make('kategori.nama_kategori'),
                TextColumn::make('isi_laporan')
                    ->label('Laporan'),
                TextColumn::make('status')
                    ->color(fn ($state) => match ($state) {
                        'Menunggu' => 'warning',
                        'Proses' => 'info',
                        'Selesai' => 'success',
                        default => 'gray',
                    })
                    ->badge(),
                TextColumn::make('tanggapan')
                    ->limit(50)
                    ->label('Respon Tanggapan')
                    ->placeholder('Belum ada tanggapan'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                  ->visible(fn ($record) => $record->status === 'Menunggu'),
                // DeleteAction::make()
                //   ->visible(fn ($record) => $record->status === 'Menunggu'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
