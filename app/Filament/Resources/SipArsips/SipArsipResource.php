<?php

namespace App\Filament\Resources\SipArsips;

use App\Filament\Resources\SipArsips\Pages\CreateSipArsip;
use App\Filament\Resources\SipArsips\Pages\EditSipArsip;
use App\Filament\Resources\SipArsips\Pages\ListSipArsips;
use App\Filament\Resources\SipArsips\Schemas\SipArsipForm;
use App\Filament\Resources\SipArsips\Tables\SipArsipsTable;
use App\Models\SipArsip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SipArsipResource extends Resource
{
    protected static ?string $model = SipArsip::class;

    // KUNCI UTAMA: Menyembunyikan menu dari navigasi samping
    protected static bool $navigationHidden = true;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id_arsip';

    // 🔑 SOLUSI DEFINITIF: Gunakan canViewAny untuk mencegah pemuatan di navigasi
    public static function canViewAny(): bool
    {
        // Mengembalikan false akan memastikan Resource ini tidak pernah 
        // muncul di menu navigasi sidebar untuk user mana pun.
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return SipArsipForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SipArsipsTable::configure($table);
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
            'index' => ListSipArsips::route('/'),
            'create' => CreateSipArsip::route('/create'),
            'edit' => EditSipArsip::route('/{record}/edit'),
        ];
    }
}
