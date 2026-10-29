@extends('layouts.admin')

@section('page-title', 'Détails de la note')
@section('page-description', 'Détails d’une note EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-5xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Fiche d’évaluation</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détails de la note</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.notes.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
            <a href="{{ route('admin.notes.edit', $note->id) }}" class="inline-flex min-h-11 items-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Modifier</a>
        </div>
    </header>

    <section class="mb-6 overflow-hidden rounded-xl bg-[#122f47] text-white shadow-[0_18px_45px_#1b334620]" aria-label="Résultat">
        <div class="h-1.5 bg-[#d9b36c]"></div>
        <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">{{ $note->matiere->nom }}</p>
                <h2 class="mt-2 font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight sm:text-5xl">{{ $note->eleve->prenom }} {{ $note->eleve->nom }}</h2>
                <p class="mt-2 text-sm text-white/75">{{ $note->type_evaluation }}</p>
            </div>
            <div class="w-fit rounded-lg border border-white/20 bg-white/10 px-6 py-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Note obtenue</p>
                <p class="mt-1 font-['Cormorant_Garamond'] text-4xl font-semibold text-[#e6c786]">{{ number_format($note->note, 2, ',', ' ') }} / 20</p>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="note-info-title">
        <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Informations</p>
                <h3 id="note-info-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Détail de l’évaluation</h3>
            </div>
        </div>
        <dl class="grid gap-x-8 gap-y-6 sm:grid-cols-2">
            <div><dt class="text-xs text-[#788492]">Élève</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $note->eleve->prenom }} {{ $note->eleve->nom }} ({{ $note->eleve->identifiant }})</dd></div>
            <div><dt class="text-xs text-[#788492]">Classe</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $note->eleve->classe->nom ?? 'Non affectée' }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Matière</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $note->matiere->nom }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Type d’évaluation</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $note->type_evaluation }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Note</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ number_format($note->note, 2, ',', ' ') }} / 20</dd></div>
            <div><dt class="text-xs text-[#788492]">Coefficient</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ number_format($note->coefficient, 2, ',', ' ') }}</dd></div>
            <div><dt class="text-xs text-[#788492]">Date de l’évaluation</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $note->date_evaluation }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-xs text-[#788492]">Observation</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-[#526575]">{{ $note->observation ?: 'Aucune observation.' }}</dd></div>
        </dl>
    </section>
</main>
@endsection
