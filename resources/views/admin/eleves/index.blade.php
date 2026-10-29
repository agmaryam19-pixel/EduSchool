@extends('layouts.admin')

@section('page-title', 'Élèves')
@section('page-description', 'Gestion des élèves EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Élèves</h1>
            <p class="mt-3 text-sm text-[#788492]">Gestion des inscriptions et des dossiers élèves</p>
        </div>
        <a href="{{ url('/admin/dashboard') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-[#cbd2d5] bg-white px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">
            <span aria-hidden="true">←</span> Tableau de bord
        </a>
    </header>

    @if (session('success'))
        <div role="status" class="mb-5 border border-[#bcd9d3] border-l-4 border-l-[#2e8c84] bg-white px-5 py-4 text-sm text-[#276f68]">
            {{ session('success') }}
        </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-label="Liste des élèves">
        <div class="flex justify-end border-b border-[#e7e6e1] p-5 sm:p-6">
            <a href="{{ route('admin.eleves.create') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">
                <span class="text-lg leading-none" aria-hidden="true">+</span> Ajouter un élève
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead class="bg-[#f6f1e7] text-[11px] uppercase tracking-wider text-[#788492]">
                    <tr>
                        <th class="px-5 py-4 font-bold">Identifiant</th>
                        <th class="px-5 py-4 font-bold">Nom</th>
                        <th class="px-5 py-4 font-bold">Prénom</th>
                        <th class="px-5 py-4 font-bold">Classe</th>
                        <th class="px-5 py-4 font-bold">Année scolaire</th>
                        <th class="px-5 py-4 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efeee9] text-sm">
                    @foreach ($eleves as $eleve)
                        <tr class="transition hover:bg-[#fcfbf8]">
                            <td class="whitespace-nowrap px-5 py-5 font-semibold text-[#122f47]">{{ $eleve->identifiant }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $eleve->nom }}</td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $eleve->prenom }}</td>
                            <td class="whitespace-nowrap px-5 py-5"><span class="bg-[#eaf5f3] px-3 py-1.5 text-xs font-semibold text-[#276f68]">{{ $eleve->classe->nom ?? 'Non affectée' }}</span></td>
                            <td class="whitespace-nowrap px-5 py-5">{{ $eleve->annee_scolaire }}</td>
                            <td class="whitespace-nowrap px-5 py-5">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.eleves.show', $eleve->id) }}" class="rounded-md border border-[#dfe5e8] px-3 py-2 text-xs font-semibold text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Voir</a>
                                    <a href="{{ route('admin.eleves.edit', $eleve->id) }}" class="rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-3 py-2 text-xs font-semibold text-[#276f68] transition hover:bg-[#eaf5f3]">Modifier</a>
                                    <form method="POST" action="{{ route('admin.eleves.destroy', $eleve->id) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cet élève ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-[#ead4d0] px-3 py-2 text-xs font-semibold text-[#a95750] transition hover:bg-[#b85c55] hover:text-white">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($eleves->isEmpty())
                        <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-[#788492]">Aucun élève enregistré pour le moment.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        <footer class="flex flex-col gap-2 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-4 text-xs text-[#788492] sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <span>{{ $eleves->count() }} élève(s) enregistré(s)</span>
            <span>EduSchool · Gestion des élèves</span>
        </footer>
    </section>
</main>
@endsection
