<?php

namespace App\Filament\Resources\Tanggapans\Tables;

use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TanggapansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('id')
                    ->label('No'),
                TextColumn::make('pengaduan.nama_siswa')
                    ->label('Nama Siswa')
                    ->searchable(),
                TextColumn::make('pengaduan.tgl_pengaduan')
                    ->label('Tanggal Pengaduan')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('pengaduan.isi_laporan')
                    ->label('Laporan Pengaduan')
                    ->limit(50)
                    ->sortable(),
                // TextColumn::make('tgl_tanggapan')
                //     ->label('Tanggal Tanggapan')
                //     ->date()
                //     ->sortable(),
                TextColumn::make('tanggapan')
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('status')
                     ->color(fn ($state) => match ($state) {
                        'Menunggu' => 'warning',
                        'Proses' => 'info',
                        'Selesai' => 'success',
                        default => 'gray',
                    })
                    ->badge(),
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
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
