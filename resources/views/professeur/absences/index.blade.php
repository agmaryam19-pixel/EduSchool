@extends('layouts.space')

@section('title', 'Mes absences')
@section('space-name', 'Espace professeur')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @include('shared.space-header', [
        'spaceLabel' => 'Espace professeur',
        'firstName' => $professeur->prenom,
        'fullName' => $professeur->prenom . ' ' . $professeur->nom,
        'subtitle' => 'Consultez et gérez les absences de vos classes et matières.',
        'links' => [
            ['label' => 'Mon espace', 'href' => route('professeur.espace')],
            ['label' => 'Mes notes', 'href' => route('professeur.notes.index')],
            ['label' => 'Mes absences', 'href' => route('professeur.absences.index')],
        ],
    ])

    <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Espace professeur</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">Mes absences</h1>
            <p class="mt-2 text-sm text-[#788492]">Les absences affichées concernent uniquement vos séances.</p>
        </div>
        <a href="{{ route('professeur.absences.create') }}" class="inline-flex min-h-11 items-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] hover:bg-[#e4c281]">Enregistrer une absence</a>
    </header>

    @if (session('success'))
        <p class="mb-4 rounded-lg border border-[#b8ddd5] bg-[#eaf5f3] p-4 text-sm text-[#276f68]">{{ session('success') }}</p>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        @if ($absences->isEmpty())
            <p class="p-6 text-sm text-[#788492]">Aucune absence n’est disponible pour vos classes et matières.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-[#fbfaf7] text-xs uppercase tracking-wide text-[#788492]">
                        <tr>
                            <th class="px-5 py-4">Élève</th><th class="px-5 py-4">Classe</th><th class="px-5 py-4">Matière</th>
                            <th class="px-5 py-4">Date</th><th class="px-5 py-4">Horaire</th><th class="px-5 py-4">Statut</th><th class="px-5 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e7e6e1] text-[#344a5d]">
                        @foreach ($absences as $absence)
                            <tr>
                                <td class="px-5 py-4">{{ $absence->eleve->prenom ?? '' }} {{ $absence->eleve->nom ?? 'Élève indisponible' }}</td>
                                <td class="px-5 py-4">{{ $absence->eleve->classe->nom ?? '—' }}</td>
                                <td class="px-5 py-4">{{ $absence->matiere->nom ?? '—' }}</td>
                                <td class="px-5 py-4">{{ $absence->date_absence }}</td>
                                <td class="px-5 py-4">{{ substr($absence->heure_debut, 0, 5) }}–{{ substr($absence->heure_fin, 0, 5) }}</td>
                                <td class="px-5 py-4">{{ $absence->statut }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('professeur.absences.edit', $absence->id) }}" class="font-semibold text-[#276f68] hover:underline">Modifier</a>
                                        <form method="POST" action="{{ route('professeur.absences.destroy', $absence->id) }}" onsubmit="return confirm('Supprimer cette absence ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-700 hover:underline">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
@endsection
