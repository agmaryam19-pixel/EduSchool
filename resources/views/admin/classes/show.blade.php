@extends('layouts.admin')

@section('page-title', 'Détails de la classe')
@section('page-description', 'Gestion scolaire EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Dossier de classe</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ $classe->nom }}</h1>
            <p class="mt-3 text-sm text-[#788492]">{{ $classe->niveau }} · Année scolaire {{ $classe->annee_scolaire }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.classes.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
            <a href="{{ route('admin.classes.edit', $classe->id) }}" class="inline-flex min-h-11 items-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Modifier</a>
        </div>
    </header>

    <section class="mb-6 grid gap-4 sm:grid-cols-3" aria-label="Résumé de la classe">
        <article class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-[#788492]">Niveau</p><p class="mt-2 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">{{ $classe->niveau }}</p></article>
        <article class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-[#788492]">Salle</p><p class="mt-2 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">{{ $classe->salle }}</p></article>
        <article class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-[#788492]">Élèves inscrits</p><p class="mt-2 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#2e8c84]">{{ $classe->eleves->count() }}</p></article>
    </section>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]">
        <div class="border-b border-[#e7e6e1] p-5 sm:p-6">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Élèves de cette classe</h2>
            <p class="mt-1 text-xs text-[#788492]">Liste des élèves actuellement associés à {{ $classe->nom }}.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse text-left">
                <thead class="bg-[#f6f1e7] text-[11px] uppercase tracking-wider text-[#788492]"><tr><th class="px-5 py-4 font-bold">Identifiant</th><th class="px-5 py-4 font-bold">Prénom</th><th class="px-5 py-4 font-bold">Nom</th><th class="px-5 py-4 font-bold">Année scolaire</th></tr></thead>
                <tbody class="divide-y divide-[#efeee9] text-sm">
                    @forelse ($classe->eleves as $eleve)
                        <tr class="hover:bg-[#fcfbf8]"><td class="px-5 py-4 font-semibold text-[#122f47]">{{ $eleve->identifiant }}</td><td class="px-5 py-4">{{ $eleve->prenom }}</td><td class="px-5 py-4">{{ $eleve->nom }}</td><td class="px-5 py-4">{{ $eleve->annee_scolaire }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-[#788492]">Aucun élève n’est actuellement affecté à cette classe.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
