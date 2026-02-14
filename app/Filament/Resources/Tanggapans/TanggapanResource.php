<?php

namespace App\Filament\Resources\Tanggapans;

use App\Filament\Resources\Tanggapans\Pages\CreateTanggapan;
use App\Filament\Resources\Tanggapans\Pages\EditTanggapan;
use App\Filament\Resources\Tanggapans\Pages\ListTanggapans;
use App\Filament\Resources\Tanggapans\Pages\ViewTanggapan;
use App\Filament\Resources\Tanggapans\Schemas\TanggapanForm;
use App\Filament\Resources\Tanggapans\Schemas\TanggapanInfolist;
use App\Filament\Resources\Tanggapans\Tables\TanggapansTable;
use App\Models\Tanggapan;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TanggapanResource extends Resource
{
    protected static ?string $model = Tanggapan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $recordTitleAttribute = 'Tanggapan';

    protected static ?string $navigationLabel = 'Tanggapan';

    public static function form(Schema $schema): Schema
    {
        return TanggapanForm::configure($schema);
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();
        return $user && $user->role === 'admin';
    }

    public static function infolist(Schema $schema): Schema
    {
        return TanggapanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TanggapansTable::configure($table);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTanggapans::route('/'),
            'create' => CreateTanggapan::route('/create'),
            'view' => ViewTanggapan::route('/{record}'),
            'edit' => EditTanggapan::route('/{record}/edit'),
        ];
    }
}
