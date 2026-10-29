@extends('layouts.space')

@section('title', 'Espace professeur')
@section('space-name', 'Espace professeur')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @include('shared.space-header', [
    'spaceLabel' => 'Espace professeur',
    'firstName' => $professeur->prenom,
    'fullName' => $professeur->prenom . ' ' . $professeur->nom,
    'subtitle' => 'Vos informations et votre planning pédagogique.',
    'links' => [
        ['label' => 'Mes informations', 'href' => '#mes-informations'],
        ['label' => 'Ma matière', 'href' => '#ma-matiere'],
        ['label' => 'Mes classes', 'href' => '#mes-classes'],
        ['label' => 'Mes élèves', 'href' => '#mes-eleves'],
        ['label' => 'Mes notes', 'href' => route('professeur.notes.index')],
        ['label' => 'Mes absences', 'href' => route('professeur.absences.index')],
        ['label' => 'Mon emploi du temps', 'href' => '#emploi-du-temps'],
    ],
])

    <section id="mes-informations" class="mb-6 scroll-mt-40 rounded-xl bg-[#122f47] p-6 text-white shadow-[0_18px_45px_#1b334620] sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">Mon profil pédagogique</p>
        <h2 class="mt-2 font-['Cormorant_Garamond'] text-3xl font-semibold sm:text-4xl">{{ $professeur->prenom }} {{ $professeur->nom }}</h2>
        <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <p><span class="text-white/65">E-mail</span><br><strong class="break-all">{{ $professeur->email }}</strong></p>
            <p><span class="text-white/65">Téléphone</span><br><strong>{{ $professeur->telephone }}</strong></p>
            <p><span class="text-white/65">Spécialité</span><br><strong>{{ $professeur->specialite }}</strong></p>
            <p><span class="text-white/65">Statut</span><br><strong>{{ $professeur->statut }}</strong></p>
        </div>
    </section>

    <section id="ma-matiere" class="mb-6 scroll-mt-40 rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-6">
        <h2 class="mb-4 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Ma matière</h2>
        @if ($professeur->matiere)
            <p class="inline-flex rounded-full bg-[#eaf5f3] px-4 py-2 text-sm font-semibold text-[#276f68]">{{ $professeur->matiere->nom }}</p>
        @else
            <p class="text-sm text-[#788492]">Aucune matière n’est actuellement associée à votre fiche.</p>
        @endif
    </section>

    <section id="mes-classes" class="mb-6 scroll-mt-40 rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-6">
        <h2 class="mb-4 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mes classes</h2>
        @if ($classes->isEmpty())
            <p class="text-sm text-[#788492]">Aucune classe n’est encore associée à vos séances.</p>
        @else
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($classes as $classe)
                    <article class="rounded-lg border border-[#e7e6e1] bg-[#fbfaf7] p-4">
                        <h3 class="font-semibold text-[#122f47]">{{ $classe->nom }}</h3>
                        <p class="mt-1 text-sm text-[#788492]">{{ $classe->niveau }} · Salle {{ $classe->salle }}</p>
                        <p class="mt-1 text-xs text-[#9aa4ae]">{{ $classe->annee_scolaire }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section id="mes-eleves" class="mb-6 scroll-mt-40 overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        <div class="border-b border-[#e7e6e1] px-5 py-4 sm:px-6">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mes élèves</h2>
            <p class="mt-1 text-sm text-[#788492]">Élèves des classes associées à vos séances.</p>
        </div>

        @if ($classes->isEmpty())
            <p class="p-5 text-sm text-[#788492] sm:p-6">Aucune classe n'est associée à vos séances.</p>
        @elseif ($eleves->isEmpty())
            <p class="p-5 text-sm text-[#788492] sm:p-6">Aucun élève n'est inscrit dans vos classes pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-[#fbfaf7] text-xs uppercase tracking-wide text-[#788492]">
                        <tr>
                            <th class="px-5 py-3 font-semibold sm:px-6">Matricule</th>
                            <th class="px-5 py-3 font-semibold sm:px-6">Nom</th>
                            <th class="px-5 py-3 font-semibold sm:px-6">Prénom</th>
                            <th class="px-5 py-3 font-semibold sm:px-6">Classe</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e7e6e1] text-[#344a5d]">
                        @foreach ($eleves as $eleve)
                            <tr>
                                <td class="px-5 py-3 font-medium sm:px-6">{{ $eleve->identifiant ?: 'Non renseigné' }}</td>
                                <td class="px-5 py-3 sm:px-6">{{ $eleve->nom }}</td>
                                <td class="px-5 py-3 sm:px-6">{{ $eleve->prenom }}</td>
                                <td class="px-5 py-3 sm:px-6">{{ $eleve->classe->nom ?? 'Classe indisponible' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section id="emploi-du-temps" class="scroll-mt-40 overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        <div class="flex flex-col gap-3 border-b border-[#e7e6e1] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mon emploi du temps</h2>
            <a href="{{ route('professeur.emploi-du-temps.pdf') }}" class="inline-flex min-h-10 items-center justify-center rounded-md bg-[#d9b36c] px-4 text-xs font-bold text-[#1b3143] transition hover:bg-[#e4c281]">Télécharger l'emploi du temps PDF</a>
        </div>
        @php($jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'])
        <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3 sm:p-6">
            @foreach ($jours as $jour)
                <section class="rounded-lg border border-[#e7e6e1] bg-[#fbfaf7] p-4">
                    <h3 class="mb-3 border-b border-[#e7e6e1] pb-2 font-semibold text-[#2e8c84]">{{ $jour }}</h3>
                    @forelse ($seances->where('jour', $jour) as $seance)
                        <article class="mb-3 rounded-md border-l-2 border-[#d9b36c] bg-white p-3 text-sm last:mb-0">
                            <p class="font-semibold text-[#122f47]">{{ substr($seance->heure_debut, 0, 5) }}–{{ substr($seance->heure_fin, 0, 5) }} · {{ $seance->matiere->nom ?? 'Matière indisponible' }}</p>
                            <p class="mt-1 text-[#788492]">{{ $seance->classe->nom ?? 'Classe indisponible' }}</p>
                            <p class="text-xs text-[#788492]">Salle {{ $seance->salle }} · {{ $seance->annee_scolaire }}</p>
                        </article>
                    @empty
                        <p class="text-sm text-[#9aa4ae]">Aucune séance.</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    </section>
</main>
@endsection
