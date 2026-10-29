@extends('layouts.admin')

@section('page-title', 'Professeurs')
@section('page-description', 'Liste des professeurs EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Professeurs</h1>
            <p class="mt-3 text-sm text-[#788492]">Liste des professeurs et de leurs matières</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">
                <span aria-hidden="true">←</span> Tableau de bord
            </a>
            <a href="{{ route('professeurs.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">
                <span class="text-lg leading-none" aria-hidden="true">+</span> Ajouter un professeur
            </a>
        </div>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 border border-[#bcd9d3] border-l-4 border-l-[#2e8c84] bg-white px-5 py-4 text-sm text-[#276f68]">
            {{ session('success') }}
        </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-label="Liste des professeurs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e7e6e1] p-5 sm:p-6">
            <div>
                <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Équipe pédagogique</h2>
                <p class="mt-1 text-xs text-[#788492]">Les matières sont affichées lorsqu’elles sont attribuées.</p>
            </div>
            <span class="rounded-full bg-[#eaf5f3] px-3 py-2 text-xs font-semibold text-[#276f68]">{{ $professeurs->count() }} professeur(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] border-collapse text-left">
                <thead class="bg-[#f6f1e7] text-[11px] uppercase tracking-wider text-[#788492]">
                    <tr>
                        <th class="px-5 py-4 font-bold">Nom complet</th>
                        <th class="px-5 py-4 font-bold">E-mail</th>
                        <th class="px-5 py-4 font-bold">Téléphone</th>
                        <th class="px-5 py-4 font-bold">Spécialité</th>
                        <th class="px-5 py-4 font-bold">Matière</th>
                        <th class="px-5 py-4 font-bold">Statut</th>
                        <th class="px-5 py-4 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efeee9] text-sm">
                    @forelse ($professeurs as $professeur)
                        <tr class="transition hover:bg-[#fcfbf8]">
                            <td class="whitespace-nowrap px-5 py-5 font-semibold text-[#122f47]">{{ $professeur->prenom }} {{ $professeur->nom }}</td>
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">{{ $professeur->email ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">{{ $professeur->telephone ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-5 text-[#526575]">{{ $professeur->specialite ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <span class="rounded-full bg-[#eaf5f3] px-3 py-1.5 text-xs font-semibold text-[#276f68]">{{ $professeur->matiere->nom ?? 'Non attribuée' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <span class="rounded-full bg-[#fbf3e3] px-3 py-1.5 text-xs font-semibold text-[#8b6b2d]">{{ $professeur->statut ?: 'Non renseigné' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('professeurs.show', $professeur->id) }}" class="rounded-md border border-[#dfe5e8] px-3 py-2 text-xs font-semibold text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Voir détails</a>
                                    <a href="{{ route('professeurs.edit', $professeur->id) }}" class="rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-3 py-2 text-xs font-semibold text-[#276f68] transition hover:bg-[#eaf5f3]">Modifier</a>
                                    <form method="POST" action="{{ route('professeurs.destroy', $professeur->id) }}" onsubmit="return confirm('Supprimer ce professeur ? Ses créneaux d’emploi du temps associés seront également supprimés.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-[#ead4d0] px-3 py-2 text-xs font-semibold text-[#a95750] transition hover:bg-[#b85c55] hover:text-white">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <p class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Aucun professeur pour le moment</p>
                                <p class="mt-2 text-sm text-[#788492]">Les professeurs enregistrés apparaîtront dans cette liste.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4 text-xs text-[#788492] sm:px-6">
            EduSchool · Gestion des professeurs
        </footer>
    </section>
</main>
@endsection
