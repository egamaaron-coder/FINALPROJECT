<div class="library-login lib:overflow-hidden lib:rounded-3xl lib:shadow-xl lib:bg-white lib:dark:bg-slate-900">
    <header class="library-banner lib:px-7 lib:py-6 lib:sm:px-10 lib:text-lg lib:font-semibold lib:text-white">
        Library Management System
    </header>
    <section class="lib:p-7 lib:sm:p-10">
        <h1 class="lib:text-3xl lib:font-bold lib:tracking-tight">{{ $this->getHeading() }}</h1>
        <p class="lib:mt-2 lib:mb-8 lib:text-sm lib:text-slate-600 lib:dark:text-slate-300">Use your library staff account to continue.</p>
        {{ $this->content }}
    </section>
    <x-filament-actions::modals />
</div>
