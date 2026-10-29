@extends('layouts.admin')

@section('page-title', 'Recherche globale')
@section('page-description', 'Resultats de recherche dans EduSchool.')

@section('content')
<main class="min-w-0 w-full px-4 py-5 sm:px-7 lg:px-9 lg:py-8">
    <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#2e8c84]">Espace de gestion</p>
            <h1 class="mt-1 font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47] sm:text-5xl">Recherche globale</h1>
            <p class="mt-2 text-sm text-[#788492]">Resultats pour <strong id="search-query-label" class="text-[#344a5d]">&laquo; {{ $recherche }} &raquo;</strong></p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-10 items-center rounded-lg border border-[#e5dfd3] bg-white px-4 text-sm font-semibold text-[#344a5d] transition hover:border-[#2e8c84] hover:text-[#276f68]">
            Retour au tableau de bord
        </a>
    </header>

    <section class="mb-6 rounded-2xl border border-[#e5dfd3] bg-white p-4 shadow-sm sm:p-5" aria-label="Relancer la recherche">
        <form action="{{ route('admin.search') }}" method="GET" data-live-search="page" data-search-results="#search-results" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="min-w-0 flex-1">
                <label for="admin-search-results" class="mb-2 block text-sm font-semibold text-[#122f47]">Modifier la recherche</label>
                <input id="admin-search-results" type="search" name="q" value="{{ $recherche }}" maxlength="100" class="min-h-12 w-full rounded-xl border border-[#e5dfd3] bg-[#fbfaf7] px-4 py-3 text-sm text-[#203b50] outline-none focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20" placeholder="Nom, matricule, classe, matiere ou code">
                @error('q')
                    <p class="mt-2 text-sm text-[#b6534d]">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-2">
                <button type="submit" class="min-h-12 flex-1 rounded-xl bg-[#122f47] px-5 text-sm font-semibold text-white transition hover:bg-[#1d5260] focus:outline-none focus:ring-2 focus:ring-[#2e8c84] focus:ring-offset-2 sm:flex-none">Rechercher</button>
                <button type="button" data-clear-search class="hidden min-h-12 items-center justify-center rounded-xl border border-[#e5dfd3] bg-[#fbfaf7] px-4 text-sm font-semibold text-[#647187] transition hover:border-[#2e8c84] hover:text-[#276f68] focus:outline-none focus:ring-2 focus:ring-[#2e8c84] focus:ring-offset-2">Effacer</button>
            </div>
        </form>
    </section>

    <div id="search-results" aria-live="polite" aria-atomic="true">
        @include('admin.partials.search-results')
    </div>
</main>
@include('admin.partials.live-search-script')
@endsection
