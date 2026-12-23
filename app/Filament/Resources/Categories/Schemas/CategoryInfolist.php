<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category Information')
                    ->description('This section contains the category information.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('id')
                            ->label('ID'),
                        TextEntry::make('name'),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state) => $state === 'Active' ? 'success' : 'gray'),
                        TextEntry::make('created_at')
                            ->dateTime('M j, Y H:i'),
                        TextEntry::make('updated_at')
                            ->dateTime('M j, Y H:i'),
                    ]),
            ]);
    }
}
