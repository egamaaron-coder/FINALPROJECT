<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Borrowing;
use Filament\Widgets\Widget;

class LibraryOverview extends Widget
{
    protected string $view = 'library.overview';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    protected function getViewData(): array
    {
        $open = Borrowing::whereNull('return_date');

        return [
            'copies' => Book::sum('quantity'),
            'titles' => Book::count(),
            'overdue' => $open->whereDate('due_date', '<', today())->count(),
        ];
    }
}
