@extends('layouts.space')

@section('title', 'Espace élève')
@section('space-name', 'Espace élève')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @include('shared.space-header', [
    'spaceLabel' => 'Espace élève',
    'firstName' => $eleve->prenom,
    'fullName' => $eleve->prenom . ' ' . $eleve->nom,
    'subtitle' => 'Vos informations et votre suivi scolaire.',
    'links' => [
        ['label' => 'Mes informations', 'href' => '#mes-informations'],
        ['label' => 'Mes notes', 'href' => '#mes-notes'],
        ['label' => 'Mes absences', 'href' => '#mes-absences'],
        ['label' => 'Mon emploi du temps', 'href' => '#emploi-du-temps'],
    ],
])

    <section id="mes-informations" class="mb-6 scroll-mt-40 rounded-xl bg-[#122f47] p-6 text-white shadow-[0_18px_45px_#1b334620] sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
            @if ($eleve->photo)
                <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Photo de {{ $eleve->prenom }} {{ $eleve->nom }}" class="h-28 w-28 shrink-0 rounded-full border-4 border-[#d9b36c] object-cover sm:h-32 sm:w-32">
            @else
                <div class="grid h-28 w-28 shrink-0 place-items-center rounded-full border-4 border-[#d9b36c] bg-[#2e8c84] font-['Cormorant_Garamond'] text-4xl font-semibold text-white sm:h-32 sm:w-32" aria-label="Avatar de remplacement">
                    {{ strtoupper(substr($eleve->prenom, 0, 1)) }}{{ strtoupper(substr($eleve->nom, 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">Mon dossier · {{ $eleve->identifiant }}</p>
                <h2 class="mt-2 break-words font-['Cormorant_Garamond'] text-3xl font-semibold sm:text-4xl">{{ $eleve->prenom }} {{ $eleve->nom }}</h2>
                <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <p><span class="text-white/65">Classe</span><br><strong>{{ $eleve->classe->nom ?? 'Non affectée' }}</strong></p>
                    <p><span class="text-white/65">Année scolaire</span><br><strong>{{ $eleve->annee_scolaire }}</strong></p>
                    <p><span class="text-white/65">Date de naissance</span><br><strong>{{ $eleve->date_naissance }}</strong></p>
                    <p><span class="text-white/65">E-mail du compte</span><br><strong class="break-all">{{ auth()->user()->email }}</strong></p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-6 rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-6">
        <h2 class="mb-4 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mes informations personnelles</h2>
        <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-[#788492]">Lieu de naissance</dt><dd class="mt-1 font-semibold">{{ $eleve->lieu_naissance ?: 'Non renseigné' }}</dd></div>
            <div><dt class="text-[#788492]">Genre</dt><dd class="mt-1 font-semibold">{{ $eleve->genre }}</dd></div>
            <div><dt class="text-[#788492]">Nationalité</dt><dd class="mt-1 font-semibold">{{ $eleve->nationalite ?: 'Non renseignée' }}</dd></div>
            <div><dt class="text-[#788492]">Statut</dt><dd class="mt-1 font-semibold">{{ $eleve->statut }}</dd></div>
            <div><dt class="text-[#788492]">Téléphone</dt><dd class="mt-1 font-semibold">{{ $eleve->telephone ?: 'Non renseigné' }}</dd></div>
            <div><dt class="text-[#788492]">Responsable légal</dt><dd class="mt-1 font-semibold">{{ $eleve->nom_responsable ?: 'Non renseigné' }}</dd></div>
            <div><dt class="text-[#788492]">Lien de parenté</dt><dd class="mt-1 font-semibold">{{ $eleve->lien_parente ?: 'Non renseigné' }}</dd></div>
            <div><dt class="text-[#788492]">Téléphone du responsable</dt><dd class="mt-1 font-semibold">{{ $eleve->telephone_responsable ?: 'Non renseigné' }}</dd></div>
        </dl>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section id="mes-notes" class="scroll-mt-40 overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
            <div class="border-b border-[#e7e6e1] px-5 py-4 sm:px-6"><h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mes notes</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="bg-[#f6f1e7] text-xs uppercase text-[#788492]"><tr><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Évaluation</th><th class="px-5 py-3">Note</th><th class="px-5 py-3">Date</th></tr></thead>
                    <tbody class="divide-y divide-[#efeee9]">
                    @forelse ($eleve->notes as $note)
                        <tr><td class="px-5 py-4">{{ $note->matiere->nom ?? 'Matière indisponible' }}</td><td class="px-5 py-4">{{ $note->type_evaluation }}</td><td class="px-5 py-4 font-semibold text-[#122f47]">{{ $note->note }} / 20</td><td class="px-5 py-4">{{ $note->date_evaluation }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-[#788492]">Aucune note disponible.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="mes-absences" class="scroll-mt-40 overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
            <div class="border-b border-[#e7e6e1] px-5 py-4 sm:px-6"><h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Mes absences</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[440px] text-left text-sm">
                    <thead class="bg-[#f6f1e7] text-xs uppercase text-[#788492]"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Horaire</th><th class="px-5 py-3">Statut</th></tr></thead>
                    <tbody class="divide-y divide-[#efeee9]">
                    @forelse ($eleve->absences as $absence)
                        <tr><td class="px-5 py-4">{{ $absence->date_absence }}</td><td class="px-5 py-4">{{ $absence->matiere->nom ?? 'Matière indisponible' }}</td><td class="px-5 py-4">{{ substr($absence->heure_debut, 0, 5) }}–{{ substr($absence->heure_fin, 0, 5) }}</td><td class="px-5 py-4">{{ $absence->statut }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-[#788492]">Aucune absence disponible.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section id="emploi-du-temps" class="mt-6 scroll-mt-40 overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        <div class="flex flex-col gap-3 border-b border-[#e7e6e1] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Emploi du temps de ma classe</h2>
                <p class="mt-1 text-sm text-[#788492]">{{ $eleve->classe->nom ?? 'Aucune classe affectée' }} · {{ $eleve->annee_scolaire }}</p>
            </div>
            <a href="{{ route('eleve.emploi-du-temps.pdf') }}" class="inline-flex min-h-10 items-center justify-center rounded-md bg-[#d9b36c] px-4 text-xs font-bold text-[#1b3143] transition hover:bg-[#e4c281]">Télécharger l'emploi du temps PDF</a>
        </div>
        @php($jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'])
        <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3 sm:p-6">
            @foreach ($jours as $jour)
                <section class="rounded-lg border border-[#e7e6e1] bg-[#fbfaf7] p-4">
                    <h3 class="mb-3 border-b border-[#e7e6e1] pb-2 font-semibold text-[#2e8c84]">{{ $jour }}</h3>
                    @forelse ($seances->where('jour', $jour) as $seance)
                        <article class="mb-3 rounded-md border-l-2 border-[#d9b36c] bg-white p-3 text-sm last:mb-0">
                            <p class="font-semibold text-[#122f47]">{{ substr($seance->heure_debut, 0, 5) }}–{{ substr($seance->heure_fin, 0, 5) }} · {{ $seance->matiere->nom ?? 'Matière indisponible' }}</p>
                            <p class="mt-1 text-[#788492]">{{ $seance->professeur->prenom ?? '' }} {{ $seance->professeur->nom ?? '' }}</p>
                            <p class="text-xs text-[#788492]">Salle {{ $seance->salle }}</p>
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
