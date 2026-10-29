@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.space')

@section('page-title', 'Notifications')
@section('page-description', 'Vos notifications EduSchool.')
@section('title', 'Notifications')
@section('space-name', 'Notifications')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @if ($utilisateur->role !== 'admin')
        @include('shared.space-header', [
            'spaceLabel' => $utilisateur->role === 'eleve' ? 'Espace élève' : 'Espace professeur',
            'firstName' => $utilisateur->name,
            'fullName' => $utilisateur->name,
            'subtitle' => 'Consultez vos notifications.',
            'links' => [
                ['label' => 'Mon espace', 'href' => $utilisateur->role === 'eleve' ? route('eleve.espace') : route('professeur.espace')],
                ['label' => 'Notifications', 'href' => route('notifications.index')],
            ],
        ])
    @endif

    <header class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">EduSchool</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">Notifications</h1>
        <p class="mt-2 text-sm text-[#788492]">Vous pouvez consulter ici les messages liés à votre espace.</p>
    </header>

    @if (session('success'))
        <p class="mb-4 rounded-lg border border-[#b8ddd5] bg-[#eaf5f3] p-4 text-sm text-[#276f68]">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</p>
    @endif

    <section class="space-y-3">
        @forelse ($notifications as $notification)
            <article class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-sm {{ $notification->read_at ? '' : 'border-l-4 border-l-[#2e8c84]' }}">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="font-semibold text-[#122f47]">{{ $notification->data['titre'] ?? 'Notification EduSchool' }}</h2>
                        <p class="mt-1 text-sm text-[#526575]">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="mt-2 text-xs text-[#8b96a1]">{{ $notification->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    @if (! $notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="rounded-md border border-[#2e8c84] px-3 py-2 text-xs font-bold text-[#276f68] hover:bg-[#eaf5f3]">Marquer comme lue</button>
                        </form>
                    @else
                        <span class="text-xs font-semibold text-[#788492]">Lue</span>
                    @endif
                </div>
                @if (! empty($notification->data['url']))
                    <a href="{{ $notification->data['url'] }}" class="mt-3 inline-block text-xs font-bold text-[#276f68] hover:underline">Ouvrir mon espace</a>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-[#e7e6e1] bg-white p-6 text-sm text-[#788492]">Vous n’avez aucune notification pour le moment.</div>
        @endforelse
    </section>
</main>
@endsection
