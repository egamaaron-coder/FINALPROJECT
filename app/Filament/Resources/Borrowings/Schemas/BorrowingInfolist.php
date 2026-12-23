<?php

namespace App\Filament\Resources\Borrowings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BorrowingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Borrowing Information')
                    ->description('This section contains the borrowing information.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('id')
                            ->label('ID'),
                        TextEntry::make('borrower_name'),
                        TextEntry::make('book.title')
                            ->label('Book'),
                        TextEntry::make('borrow_date')
                            ->date()
                            ->placeholder('-'),
                        TextEntry::make('due_date')
                            ->date()
                            ->placeholder('-'),
                        TextEntry::make('return_date')
                            ->date()
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state) => $state === 'Returned' ? 'success' : 'warning'),
                        TextEntry::make('created_at')
                            ->dateTime('M j, Y H:i'),
                        TextEntry::make('updated_at')
                            ->dateTime('M j, Y H:i'),
                    ]),
            ]);
    }
}
