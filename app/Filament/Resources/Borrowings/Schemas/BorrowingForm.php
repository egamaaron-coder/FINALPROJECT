<?php

namespace App\Filament\Resources\Borrowings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BorrowingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Borrowing Information')
                    ->description('Please fill out the borrowing information below.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('borrower_name')
                            ->required()
                            ->maxLength(255),
                        Select::make('book_id')
                            ->label('Book')
                            ->relationship('book', 'title')
                            ->searchable(['title', 'isbn'])
                            ->preload()
                            ->required(),
                        DatePicker::make('borrow_date')
                            ->default(today())
                            ->maxDate(today())
                            ->required(),
                        DatePicker::make('due_date')
                            ->default(today()
                                ->addDays(14))
                            ->afterOrEqual('borrow_date')
                            ->required(),
                        DatePicker::make('return_date')
                            ->afterOrEqual('borrow_date')
                            ->maxDate(today())
                            ->helperText('Leave blank until the book is returned.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
