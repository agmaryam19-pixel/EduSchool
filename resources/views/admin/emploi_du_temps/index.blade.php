@extends('layouts.admin')

@section('page-title', 'Emploi du temps')
@section('page-description', 'Planning hebdomadaire EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Emploi du temps</h1>
            <p class="mt-3 text-sm text-[#788492]">Planning hebdomadaire des séances par jour et par classe</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Tableau de bord</a>
            <a href="{{ route('admin.emploi-du-temps.pdf') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#bcd9d3] bg-[#eaf5f3] px-4 text-xs font-bold text-[#276f68] transition hover:bg-[#dcefeb]">Télécharger l'emploi du temps PDF</a>
            <a href="{{ route('admin.emploi-du-temps.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Ajouter une séance</a>
        </div>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-md border border-[#bcd9d3] bg-[#eaf5f3] px-4 py-3 text-sm font-semibold text-[#276f68]">{{ session('success') }}</div>
    @endif

    @if ($seances->isEmpty())
        <section class="rounded-xl border border-[#e7e6e1] bg-white px-5 py-14 text-center shadow-[0_18px_45px_#1b334610]">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Aucune séance enregistrée</h2>
            <p class="mt-2 text-sm text-[#788492]">Le planning hebdomadaire apparaîtra ici lorsque des séances auront été ajoutées.</p>
        </section>
    @else
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($jours as $jour)
                @php
                    $seancesDuJour = $seances->where('jour', $jour);
                @endphp

                <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]" aria-label="Séances du {{ strtolower($jour) }}">
                    <div class="flex items-center justify-between border-b border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4">
                        <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">{{ $jour }}</h2>
                        <span class="rounded-full bg-[#eaf5f3] px-3 py-1 text-xs font-semibold text-[#276f68]">{{ $seancesDuJour->count() }} séance(s)</span>
                    </div>

                    <div class="space-y-3 p-4">
                        @forelse ($seancesDuJour as $seance)
                            <article class="rounded-lg border border-[#e7e6e1] border-l-4 border-l-[#2e8c84] bg-white p-4">
                                <p class="text-xs font-bold text-[#276f68]">{{ substr($seance->heure_debut, 0, 5) }} – {{ substr($seance->heure_fin, 0, 5) }}</p>
                                <h3 class="mt-2 font-semibold text-[#122f47]">{{ $seance->matiere->nom }}</h3>
                                <p class="mt-1 text-sm text-[#526575]">{{ $seance->classe->nom }} · {{ $seance->professeur->prenom }} {{ $seance->professeur->nom }}</p>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs text-[#788492]">
                                    <span class="rounded bg-[#f6f1e7] px-2 py-1">Salle : {{ $seance->salle }}</span>
                                    <span class="rounded bg-[#f6f1e7] px-2 py-1">Année : {{ $seance->annee_scolaire }}</span>
                                </div>
                                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-[#efeee9] pt-3">
                                    <a href="{{ route('admin.emploi-du-temps.show', $seance->id) }}" class="rounded-md border border-[#dfe5e8] px-3 py-2 text-xs font-semibold text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Voir</a>
                                    <a href="{{ route('admin.emploi-du-temps.edit', $seance->id) }}" class="rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-3 py-2 text-xs font-semibold text-[#276f68] transition hover:bg-[#eaf5f3]">Modifier</a>
                                    <form method="POST" action="{{ route('admin.emploi-du-temps.destroy', $seance->id) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cette séance ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-[#ead4d0] px-3 py-2 text-xs font-semibold text-[#a95750] transition hover:bg-[#b85c55] hover:text-white">Supprimer</button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <p class="rounded-lg bg-[#fbfaf7] px-4 py-5 text-center text-sm text-[#788492]">Aucune séance prévue ce jour.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</main>
@endsection
