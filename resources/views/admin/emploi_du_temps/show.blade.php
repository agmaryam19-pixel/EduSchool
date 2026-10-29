@extends('layouts.admin')

@section('page-title', 'Détails de la séance')
@section('page-description', 'Détails d’une séance EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-5xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Fiche de séance</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détails de la séance</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.emploi-du-temps.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour au planning</a>
            <a href="{{ route('admin.emploi-du-temps.edit', $seance->id) }}" class="inline-flex min-h-11 items-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Modifier</a>
        </div>
    </header>

    <section class="mb-6 overflow-hidden rounded-xl bg-[#122f47] text-white shadow-[0_18px_45px_#1b334620]" aria-label="Résumé de la séance">
        <div class="h-1.5 bg-[#d9b36c]"></div>
        <div class="p-6 sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">{{ $seance->jour }} · {{ substr($seance->heure_debut, 0, 5) }}–{{ substr($seance->heure_fin, 0, 5) }}</p>
            <h2 class="mt-2 font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight sm:text-5xl">{{ $seance->matiere->nom }}</h2>
            <p class="mt-2 text-sm text-white/75">{{ $seance->classe->nom }} · {{ $seance->professeur->prenom }} {{ $seance->professeur->nom }}</p>
        </div>
    </section>

    <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="schedule-info-title">
        <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Informations</p>
                <h3 id="schedule-info-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Fiche de la séance</h3>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-6 sm:grid-cols-2">
            <div><dt class="text-xs text-[#788492]">Classe</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->classe->nom }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Matière</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->matiere->nom }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Professeur</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->professeur->prenom }} {{ $seance->professeur->nom }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Jour</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->jour }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Heure de début</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ substr($seance->heure_debut, 0, 5) }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Heure de fin</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ substr($seance->heure_fin, 0, 5) }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Salle</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->salle }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Année scolaire</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $seance->annee_scolaire }}</dd></div>
        </dl>
    </section>
</main>
@endsection
