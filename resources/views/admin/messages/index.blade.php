@extends('layouts.admin')

@section('page-title', 'Messages')
@section('page-description', 'Messages de contact reçus par EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Messages</h1>
            <p class="mt-3 text-sm text-[#788492]">Messages de contact reçus depuis le site</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">
            <span aria-hidden="true">←</span> Tableau de bord
        </a>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-md border border-[#bcd9d3] bg-[#eaf5f3] px-4 py-3 text-sm font-semibold text-[#276f68]">{{ session('success') }}</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-label="Liste des messages de contact">
        <div class="border-b border-[#e7e6e1] p-5 sm:p-6">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Tous les messages</h2>
            <p class="mt-1 text-xs text-[#788492]">{{ $messages->total() }} message(s) reçu(s)</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] border-collapse text-left">
                <thead class="bg-[#f6f1e7] text-[11px] uppercase tracking-wider text-[#788492]">
                    <tr>
                        <th class="px-5 py-4 font-bold">Date</th>
                        <th class="px-5 py-4 font-bold">Nom</th>
                        <th class="px-5 py-4 font-bold">E-mail</th>
                        <th class="px-5 py-4 font-bold">Téléphone</th>
                        <th class="px-5 py-4 font-bold">Sujet</th>
                        <th class="px-5 py-4 font-bold">Statut</th>
                        <th class="px-5 py-4 font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efeee9] text-sm">
                    @forelse ($messages as $contactMessage)
                        @php
                            $statutClasses = match ($contactMessage->statut) {
                                'Nouveau' => 'bg-[#fbf3e3] text-[#806326]',
                                'En cours' => 'bg-[#edf1f6] text-[#52789c]',
                                'Traité' => 'bg-[#eaf5f3] text-[#276f68]',
                                default => 'bg-[#f6f1e7] text-[#788492]',
                            };
                        @endphp
                        <tr class="transition hover:bg-[#fcfbf8] {{ $contactMessage->read_at === null ? 'bg-[#fffdf7]' : '' }}">
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">
                                <span class="block">{{ $contactMessage->created_at->format('d/m/Y H:i') }}</span>
                                @if ($contactMessage->read_at === null)
                                    <span class="mt-1 inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wide text-[#b6534d]"><span class="h-1.5 w-1.5 rounded-full bg-[#b6534d]" aria-hidden="true"></span>Non lu</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-5 font-semibold text-[#122f47]">{{ $contactMessage->nom_complet }}</td>
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">{{ $contactMessage->email }}</td>
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">{{ $contactMessage->telephone ?: '—' }}</td>
                            <td class="max-w-md px-5 py-5 text-[#344a5d]">{{ $contactMessage->sujet }}</td>
                            <td class="whitespace-nowrap px-5 py-5"><span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $statutClasses }}">{{ $contactMessage->statut }}</span></td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <a href="{{ route('admin.messages.show', $contactMessage->id) }}" class="rounded-md border border-[#dfe5e8] px-3 py-2 text-xs font-semibold text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Voir le message</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-[#788492]">Aucun message de contact pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4 sm:px-6">
                {{ $messages->links() }}
            </div>
        @endif

        <footer class="border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4 text-xs text-[#788492] sm:px-6">EduSchool · Messages de contact</footer>
    </section>
</main>
@endsection
