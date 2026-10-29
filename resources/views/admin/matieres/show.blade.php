@extends('layouts.admin')

@section('page-title', 'Détails de la matière')
@section('page-description', 'Détails d\'une matière EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-7 sm:px-7 lg:px-10 lg:py-10">
    <header class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('matieres.index') }}" class="mb-5 inline-flex items-center gap-2 text-xs font-semibold text-[#557080] transition hover:text-[#2e8c84]">
                <span aria-hidden="true">←</span> Retour à la liste
            </a>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Fiche matière · {{ $matiere->code }}</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détails de la matière</h1>
        </div>
        <a href="{{ route('matieres.index') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">
            Retour à la liste
        </a>
    </header>

    <section class="mb-6 overflow-hidden rounded-xl bg-[#122f47] text-white shadow-[0_18px_45px_#1b334620]" aria-label="Résumé de la matière">
        <div class="h-1.5 bg-[#d9b36c]"></div>
        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">{{ $matiere->code }}</p>
                <h2 class="mt-2 break-words font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight sm:text-5xl">{{ $matiere->nom }}</h2>
            </div>
            <div class="w-fit rounded-lg border border-white/20 bg-white/10 px-5 py-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Statut</p>
                <p class="mt-2 inline-flex rounded-full bg-[#e6c786] px-3 py-1 text-xs font-bold text-[#122f47]">{{ $matiere->statut }}</p>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="subject-info-title">
        <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Informations</p>
                <h3 id="subject-info-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Fiche de la matière</h3>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs text-[#788492]">Nom</dt>
                <dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $matiere->nom }}</dd>
            </div>
            <div>
                <dt class="text-xs text-[#788492]">Code</dt>
                <dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $matiere->code }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-[#788492]">Description</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-6 text-[#526575]">{{ $matiere->description ?: 'Aucune description renseignée.' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-[#788492]">Statut</dt>
                <dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $matiere->statut }}</dd>
            </div>
        </dl>
    </section>

    <footer class="mt-7 flex justify-center sm:justify-end">
        <a href="{{ route('matieres.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:bg-white hover:text-[#2e8c84]"><span aria-hidden="true">←</span> Retour à la liste</a>
    </footer>
</main>
@endsection
