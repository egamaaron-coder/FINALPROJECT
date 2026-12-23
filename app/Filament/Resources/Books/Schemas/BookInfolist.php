<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Book Information')
                    ->description('This section contains the book information.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('id')
                            ->label('ID'),
                        TextEntry::make('title'),
                        TextEntry::make('author'),
                        TextEntry::make('isbn')
                            ->label('ISBN'),
                        TextEntry::make('category.name')
                            ->label('Category'),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('publication_date')
                            ->date()
                            ->placeholder('-'),
                        TextEntry::make('quantity'),
                        IconEntry::make('availability')
                            ->label('Lending enabled')
                            ->boolean(),
                        TextEntry::make('created_at')
                            ->dateTime('M j, Y H:i'),
                        TextEntry::make('updated_at')
                            ->dateTime('M j, Y H:i'),
                    ]),
            ]);
    }
}
