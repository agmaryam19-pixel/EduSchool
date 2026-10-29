@extends('layouts.admin')

@section('page-title', 'Absences')
@section('page-description', 'Gestion des absences EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Absences</h1>
            <p class="mt-3 text-sm text-[#788492]">Suivi des absences des élèves</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Tableau de bord</a>
            <a href="{{ route('admin.absences.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Enregistrer une absence</a>
        </div>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-md border border-[#bcd9d3] bg-[#eaf5f3] px-4 py-3 text-sm font-semibold text-[#276f68]">{{ session('success') }}</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-label="Liste des absences">
        <div class="border-b border-[#e7e6e1] p-5 sm:p-6">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Toutes les absences</h2>
            <p class="mt-1 text-xs text-[#788492]">{{ $absences->count() }} absence(s) enregistrée(s)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] border-collapse text-left">
                <thead class="bg-[#f6f1e7] text-[11px] uppercase tracking-wider text-[#788492]">
                    <tr>
                        <th class="px-5 py-4 font-bold">Élève</th>
                        <th class="px-5 py-4 font-bold">Classe</th>
                        <th class="px-5 py-4 font-bold">Matière</th>
                        <th class="px-5 py-4 font-bold">Date</th>
                        <th class="px-5 py-4 font-bold">Horaire</th>
                        <th class="px-5 py-4 font-bold">Motif</th>
                        <th class="px-5 py-4 font-bold">Statut</th>
                        <th class="px-5 py-4 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efeee9] text-sm">
                    @forelse ($absences as $absence)
                        <tr class="transition hover:bg-[#fcfbf8]">
                            <td class="whitespace-nowrap px-5 py-5 font-semibold text-[#122f47]">{{ $absence->eleve->prenom }} {{ $absence->eleve->nom }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $absence->eleve->classe->nom ?? 'Non affectée' }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $absence->matiere->nom }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $absence->date_absence }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ substr($absence->heure_debut, 0, 5) }}–{{ substr($absence->heure_fin, 0, 5) }}</td>
                            <td class="max-w-xs px-5 py-5">{{ $absence->motif ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-5"><span class="rounded-full bg-[#eaf5f3] px-3 py-1.5 text-xs font-semibold text-[#276f68]">{{ $absence->statut }}</span></td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.absences.show', $absence->id) }}" class="rounded-md border border-[#dfe5e8] px-3 py-2 text-xs font-semibold text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Voir</a>
                                    <a href="{{ route('admin.absences.edit', $absence->id) }}" class="rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-3 py-2 text-xs font-semibold text-[#276f68] transition hover:bg-[#eaf5f3]">Modifier</a>
                                    <form method="POST" action="{{ route('admin.absences.destroy', $absence->id) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cette absence ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-[#ead4d0] px-3 py-2 text-xs font-semibold text-[#a95750] transition hover:bg-[#b85c55] hover:text-white">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-12 text-center text-sm text-[#788492]">Aucune absence enregistrée pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer class="border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4 text-xs text-[#788492] sm:px-6">EduSchool · Gestion des absences</footer>
    </section>
</main>
@endsection
