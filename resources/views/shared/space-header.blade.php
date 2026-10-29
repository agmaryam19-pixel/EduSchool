@php($notificationsNonLues = \Illuminate\Support\Facades\Schema::hasTable('notifications') ? auth()->user()->unreadNotifications()->count() : 0)

<header class="sticky top-0 z-20 -mx-4 mb-8 border-b-2 border-[#d9b36c] bg-[#f6f1e7] px-4 py-4 text-[#122f47] shadow-sm sm:-mx-7 sm:px-7 lg:-mx-10 lg:px-10">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ url('/') }}" class="font-['Cormorant_Garamond'] text-2xl font-bold text-[#122f47]">Edu<span class="text-[#2e8c84]">School</span></a>
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#2e8c84]">{{ $spaceLabel }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('notifications.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-md border border-[#d9b36c] text-[#122f47] transition hover:bg-white" aria-label="Notifications, {{ $notificationsNonLues }} non lue(s)">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @if ($notificationsNonLues > 0)
                    <span class="absolute -right-1 -top-1 min-w-5 rounded-full bg-[#2e8c84] px-1 text-center text-[10px] font-bold leading-5 text-white">{{ $notificationsNonLues }}</span>
                @endif
            </a>
            <span class="max-w-[140px] truncate text-xs font-semibold text-[#122f47] sm:max-w-none sm:text-sm">{{ $fullName }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex min-h-10 items-center rounded-md border border-[#d9b36c] bg-[#d9b36c] px-4 text-xs font-bold uppercase tracking-wider text-[#122f47] transition hover:border-[#f6f1e7] hover:bg-[#f6f1e7]">Déconnexion</button>
            </form>
        </div>
    </div>
    <nav class="mx-auto mt-3 flex max-w-7xl gap-2 overflow-x-auto" aria-label="Navigation de {{ $spaceLabel }}">
        @foreach ($links as $link)
            <a href="{{ $link['href'] }}" class="shrink-0 rounded-md px-3 py-2 text-xs font-semibold text-[#122f47] transition hover:bg-[#2e8c84] hover:text-white">{{ $link['label'] }}</a>
        @endforeach
    </nav>
    <p class="mx-auto mt-2 max-w-7xl text-xs text-[#40566b]">Bonjour, {{ $firstName }} — {{ $subtitle }}</p>
</header>
