<x-filament-widgets::widget>
    <div class="lib:grid lib:gap-6" wire:poll.60s>
        <section class="library-banner lib:flex lib:flex-wrap lib:items-center lib:justify-between lib:gap-6 lib:p-6 lib:sm:p-8 lib:rounded-2xl lib:text-white">
            <div class="lib:min-w-0">
                <p class="lib:text-sm lib:text-indigo-100">{{ today()->format('l, F j, Y') }}</p>
                <h2 class="lib:mt-2 lib:font-serif lib:text-3xl lib:sm:text-4xl lib:break-words">Welcome, {{ auth()->user()->name }}</h2>
            </div>
            <div class="lib:flex lib:flex-wrap lib:gap-3">
                <a href="{{ url('/admin/borrowings/create') }}" class="lib:inline-flex lib:items-center lib:gap-2 lib:rounded-lg lib:px-4 lib:py-2.5 lib:text-sm lib:font-semibold">
                    <x-filament::icon icon="heroicon-o-plus" class="lib:size-4"/> New borrowing
                </a>
                <a href="{{ url('/admin/books/create') }}" class="lib:inline-flex lib:items-center lib:gap-2 lib:rounded-lg lib:px-4 lib:py-2.5 lib:text-sm lib:font-semibold">
                    <x-filament::icon icon="heroicon-o-book-open" class="lib:size-4"/> Add book
                </a>
            </div>
        </section>
        <div class="lib:grid lib:sm:grid-cols-2 lib:gap-4">
            @foreach ([
                ['Total copies', $copies, 'heroicon-o-book-open', 'lib:bg-indigo-100 lib:text-indigo-800', $titles.' '.Str::plural('title', $titles)],
                ['Overdue', $overdue, 'heroicon-o-clock', 'lib:bg-rose-100 lib:text-rose-800', 'Past due date'],
            ] as [$label, $count, $icon, $color, $detail])
                <section class="lib:rounded-2xl lib:p-5 lib:bg-white lib:dark:bg-slate-900 lib:ring-1 lib:ring-slate-950/10 lib:dark:ring-white/10">
                    <div class="lib:flex lib:items-center lib:justify-between">
                        <h3 class="lib:font-medium lib:text-sm">{{ $label }}</h3>
                        <span class="lib:p-2 lib:rounded-xl {{ $color }}"><x-filament::icon :icon="$icon" class="lib:size-5"/></span>
                    </div>
                    <p class="lib:text-3xl lib:font-semibold lib:tabular-nums">{{ $count }}</p>
                    <p class="lib:mt-1 lib:text-sm lib:text-slate-600 lib:dark:text-slate-300">{{ $detail }}</p>
                </section>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
