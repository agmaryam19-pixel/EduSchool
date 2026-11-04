@extends('layouts.admin')

@section('page-title', 'Tableau de bord')
@section('page-description', 'Tableau de bord administrateur EduSchool.')

@section('content')
<main class="min-w-0 w-full px-4 py-5 sm:px-7 lg:px-9 lg:py-8">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#2e8c84]">Espace de gestion</p><h1 class="mt-1 font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight text-[#122f47] sm:text-5xl">Vue d’ensemble</h1></div>
            <div class="flex items-center gap-3 rounded-xl border border-[#e5dfd3] bg-white px-3 py-2"><span class="grid h-9 w-9 place-items-center rounded-full bg-[#f3e7cd] text-xs font-bold text-[#785b28]">MA</span><span class="hidden sm:block"><strong class="block text-xs text-[#273d50]">Maryem Aguerni</strong><small class="mt-1 block text-[10px] text-[#8c98a4]">Administratrice</small></span></div>
        </header>

        <section data-messages-unread-alert class="{{ $messagesNonLus > 0 ? '' : 'hidden' }} mb-6 flex flex-col gap-4 rounded-2xl border border-[#e8d7b8] bg-[#fffaf0] p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between" aria-label="Nouveaux messages de contact">
            <div class="flex items-start gap-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#d9b36c] text-[#122f47]" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4V6Z" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9b772f]">Nouveaux messages</p>
                    <p class="mt-1 text-sm font-semibold text-[#122f47]"><span data-messages-unread-count>{{ $messagesNonLus }}</span> nouveau{{ $messagesNonLus > 1 ? 'x' : '' }} message{{ $messagesNonLus > 1 ? 's' : '' }} de contact à consulter.</p>
                    <p class="mt-1 text-xs text-[#806326]">Les messages sont marqués comme lus dès que vous ouvrez leur détail.</p>
                </div>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-[#122f47] px-5 text-xs font-bold uppercase tracking-wide text-white transition hover:bg-[#1d5260]">Voir les messages <span aria-hidden="true">→</span></a>
        </section>

        <section class="mb-6 rounded-2xl border border-[#e5dfd3] bg-white p-4 shadow-sm sm:p-5" aria-label="Recherche globale">
            <form action="{{ route('admin.search') }}" method="GET" data-live-search="dashboard" data-search-results="#dashboard-search-results" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1">
                    <label for="admin-search" class="mb-2 block text-sm font-semibold text-[#122f47]">Recherche globale</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-[#2e8c84]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/>
                            <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                        <input id="admin-search" type="search" name="q" value="{{ old('q') }}" maxlength="100" placeholder="Nom, matricule, classe, matiere ou code" class="min-h-12 w-full rounded-xl border border-[#e5dfd3] bg-[#fbfaf7] py-3 pl-11 pr-4 text-sm text-[#203b50] outline-none placeholder:text-[#9aa4ae] focus:border-[#2e8c84] focus:bg-white focus:ring-2 focus:ring-[#2e8c84]/20">
                    </div>
                    @error('q')
                        <p class="mt-2 text-sm text-[#b6534d]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-[#122f47] px-5 text-sm font-semibold text-white transition hover:bg-[#1d5260] focus:outline-none focus:ring-2 focus:ring-[#2e8c84] focus:ring-offset-2 sm:flex-none">
                        <span>Rechercher</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                    <button type="button" data-clear-search class="hidden min-h-12 items-center justify-center rounded-xl border border-[#e5dfd3] bg-[#fbfaf7] px-4 text-sm font-semibold text-[#647187] transition hover:border-[#2e8c84] hover:text-[#276f68] focus:outline-none focus:ring-2 focus:ring-[#2e8c84] focus:ring-offset-2">
                        Effacer
                    </button>
                </div>
            </form>
            <p class="mt-3 text-xs leading-5 text-[#788492]">Recherchez un &eacute;l&egrave;ve par nom ou matricule, un professeur par nom, ou une classe et une mati&egrave;re par leurs informations.</p>
        </section>
        <div id="dashboard-search-results" class="mb-6 hidden" aria-live="polite" aria-atomic="true"></div>

        <section class="mb-6 grid overflow-hidden rounded-2xl border border-[#dceae6] bg-[#eaf5f3] md:grid-cols-[1.3fr_.7fr]" aria-label="Bienvenue">
            <div class="px-6 py-7 sm:px-9 sm:py-9"><p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#2e8c84]">Bienvenue</p><h2 class="mt-2 max-w-xl font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight text-[#122f47] sm:text-5xl">Une école bien organisée, chaque jour.</h2><p class="mt-2 max-w-lg text-sm leading-6 text-[#647187]">Retrouvez les principaux chiffres de votre établissement.</p><a href="{{ route('admin.eleves.index') }}" class="mt-5 inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#122f47] px-5 text-xs font-bold uppercase tracking-wide text-white transition hover:bg-[#1d5260]">Ouvrir les élèves <span aria-hidden="true">→</span></a></div>
            <div class="relative hidden min-h-48 items-center justify-center overflow-hidden md:flex"><div class="absolute right-10 top-8 h-36 w-36 rounded-full bg-[#d9b36c]/35"></div><div class="absolute bottom-5 right-28 h-20 w-20 rounded-full bg-[#2e8c84]/15"></div><div class="relative rounded-2xl border border-white bg-white/80 px-8 py-6 text-center shadow-sm"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#2e8c84]">Portail scolaire</span><strong class="mt-2 block font-['Cormorant_Garamond'] text-3xl font-semibold text-[#122f47]">EduSchool</strong><span class="mt-1 block text-xs text-[#788492]">Gestion de l’établissement</span></div></div>
        </section>

        <section aria-labelledby="stats-title">
            <div class="mb-3"><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#2e8c84]">Chiffres clés</p><h2 id="stats-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">L’établissement en chiffres</h2></div>
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-[#e9e3d8] bg-red-200 p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Élèves</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#eaf5f3] text-[#2e8c84]">01</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreEleves }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Inscrits dans l’établissement</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Professeurs</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#fbf3e3] text-[#9b772f]">02</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreProfesseurs }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Équipe pédagogique</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Classes</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf1f6] text-[#52789c]">03</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreClasses }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Classes enregistrées</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Matières</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#fbefed] text-[#b96d65]">04</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreMatieres }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Matières enregistrées</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Notes</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#eaf5f3] text-[#2e8c84]">05</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreNotes }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Notes enregistrées</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Absences</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#fbefed] text-[#b96d65]">06</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreAbsences }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Absences enregistrées</span></article>
                <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#788492]">Séances</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf1f6] text-[#52789c]">07</span></div><strong class="mt-4 block font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ $nombreSeances }}</strong><span class="mt-1 block text-xs text-[#8b96a1]">Séances enregistrées</span></article>
            </div>
        </section>

        <section class="mt-6 grid gap-4 xl:grid-cols-3" aria-label="Activité scolaire du jour">
            <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#b96d65]">Aujourd’hui</p><h2 class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Absences du jour</h2></div>
                    <span class="rounded-full bg-[#fbefed] px-3 py-1 text-xs font-semibold text-[#9c5550]">{{ $absencesDuJour->count() }}</span>
                </div>
                <div class="mt-4 divide-y divide-[#efeee9]">
                    @forelse ($absencesDuJour as $absence)
                        <div class="flex items-start justify-between gap-3 py-3 first:pt-0">
                            <div class="min-w-0"><p class="truncate text-sm font-semibold text-[#344a5d]">{{ $absence->eleve ? $absence->eleve->prenom . ' ' . $absence->eleve->nom : 'Élève indisponible' }}</p><p class="mt-1 text-xs text-[#788492]">{{ $absence->matiere->nom ?? 'Matière indisponible' }} · {{ substr($absence->heure_debut, 0, 5) }}</p></div>
                            <span class="shrink-0 rounded-full bg-[#fbfaf7] px-2.5 py-1 text-[10px] font-semibold text-[#806326]">{{ $absence->statut }}</span>
                        </div>
                    @empty
                        <p class="py-5 text-sm text-[#788492]">Aucune absence enregistrée aujourd’hui.</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.absences.index') }}" class="mt-2 inline-flex text-xs font-bold text-[#276f68] hover:underline">Consulter les absences</a>
            </article>

            <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm">
                <div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9b772f]">Évaluations</p><h2 class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Dernières notes</h2></div>
                <div class="mt-4 divide-y divide-[#efeee9]">
                    @forelse ($dernieresNotes as $note)
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-0">
                            <div class="min-w-0"><p class="truncate text-sm font-semibold text-[#344a5d]">{{ $note->eleve ? $note->eleve->prenom . ' ' . $note->eleve->nom : 'Élève indisponible' }}</p><p class="mt-1 truncate text-xs text-[#788492]">{{ $note->matiere->nom ?? 'Matière indisponible' }} · {{ $note->type_evaluation }}</p></div>
                            <strong class="shrink-0 font-['Cormorant_Garamond'] text-xl text-[#122f47]">{{ number_format((float) $note->note, 2, ',', ' ') }}/20</strong>
                        </div>
                    @empty
                        <p class="py-5 text-sm text-[#788492]">Aucune note n’est enregistrée pour le moment.</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.notes.index') }}" class="mt-2 inline-flex text-xs font-bold text-[#276f68] hover:underline">Consulter les notes</a>
            </article>

            <article class="rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3"><div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#2e8c84]">Aujourd’hui · {{ $jourActuel }}</p><h2 class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Emploi du temps</h2></div><span class="rounded-full bg-[#eaf5f3] px-3 py-1 text-xs font-semibold text-[#276f68]">{{ $seancesDuJour->count() }}</span></div>
                <div class="mt-4 divide-y divide-[#efeee9]">
                    @forelse ($seancesDuJour as $seance)
                        <div class="py-3 first:pt-0"><p class="text-xs font-bold text-[#276f68]">{{ substr($seance->heure_debut, 0, 5) }} – {{ substr($seance->heure_fin, 0, 5) }}</p><p class="mt-1 text-sm font-semibold text-[#344a5d]">{{ $seance->matiere->nom ?? 'Matière indisponible' }} · {{ $seance->classe->nom ?? 'Classe indisponible' }}</p><p class="mt-1 text-xs text-[#788492]">{{ $seance->professeur ? $seance->professeur->prenom . ' ' . $seance->professeur->nom : 'Professeur indisponible' }} · Salle {{ $seance->salle }}</p></div>
                    @empty
                        <p class="py-5 text-sm text-[#788492]">Aucune séance prévue aujourd’hui.</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.emploi-du-temps.index') }}" class="mt-2 inline-flex text-xs font-bold text-[#276f68] hover:underline">Ouvrir le planning</a>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-[#e9e3d8] bg-white p-5 shadow-sm sm:p-6" aria-labelledby="shortcut-title">
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9b772f]">Navigation</p>
            <h2 id="shortcut-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Accès rapides</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <a href="{{ route('admin.eleves.create') }}" class="flex items-center justify-between rounded-xl border border-[#dceae6] bg-[#f5faf9] px-4 py-3 text-sm font-semibold text-[#276f68] transition hover:bg-[#eaf5f3]">Ajouter un élève <span aria-hidden="true">→</span></a>
                <a href="{{ route('professeurs.index') }}" class="flex items-center justify-between rounded-xl border border-[#eeeae1] px-4 py-3 text-sm font-medium text-[#526575] transition hover:bg-[#fbfaf7]">Gérer les professeurs <span class="text-[#2e8c84]" aria-hidden="true">→</span></a>
                <a href="{{ route('matieres.index') }}" class="flex items-center justify-between rounded-xl border border-[#eeeae1] px-4 py-3 text-sm font-medium text-[#526575] transition hover:bg-[#fbfaf7]">Gérer les matières <span class="text-[#2e8c84]" aria-hidden="true">→</span></a>
            </div>
            <p class="mt-4 text-xs text-[#98a3ae]">Les autres modules sont accessibles depuis le menu latéral.</p>
        </section>

        
</main>
@include('admin.partials.live-search-script')
@endsection
