<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RoomInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('room_name'),
                TextEntry::make('capacity')
                    ->numeric(),
                TextEntry::make('location'),
            ]);
    }
}
