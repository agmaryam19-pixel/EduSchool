@extends('layouts.admin')

@section('page-title', 'Détails de l\'élève')
@section('page-description', 'Dossier élève EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-7 sm:px-7 lg:px-10 lg:py-10">
    <header class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('admin.eleves.index') }}" class="mb-5 inline-flex items-center gap-2 text-xs font-semibold text-[#557080] transition hover:text-[#2e8c84]">
                <span aria-hidden="true">←</span> Retour à la liste
            </a>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Dossier élève · {{ $eleve->identifiant }}</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détails de l'élève</h1>
        </div>
        <a href="{{ route('admin.eleves.edit', $eleve->id) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md bg-[#d9b36c] px-6 text-xs font-bold uppercase tracking-wider text-[#1b3143] shadow-sm transition hover:bg-[#e4c281]">
            Modifier le dossier <span aria-hidden="true">→</span>
        </a>
    </header>

    <section class="mb-6 overflow-hidden rounded-xl bg-[#122f47] text-white shadow-[0_18px_45px_#1b334620]" aria-label="Résumé du dossier">
        <div class="h-1.5 bg-[#d9b36c]"></div>
        <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:p-8 lg:p-9">
            @if ($eleve->photo)
                <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Photo de {{ $eleve->prenom }} {{ $eleve->nom }}" class="h-28 w-28 shrink-0 rounded-full border-4 border-[#d9b36c] object-cover sm:h-32 sm:w-32">
            @else
                <div class="grid h-28 w-28 shrink-0 place-items-center rounded-full border-4 border-[#d9b36c] bg-[#2e8c84] font-['Cormorant_Garamond'] text-4xl font-semibold text-white sm:h-32 sm:w-32" aria-label="Avatar de remplacement">
                    {{ strtoupper(substr($eleve->prenom, 0, 1)) }}{{ strtoupper(substr($eleve->nom, 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-[#e6c786]">{{ $eleve->identifiant }}</p>
                <h2 class="mt-2 break-words font-['Cormorant_Garamond'] text-4xl font-semibold leading-tight sm:text-5xl">{{ $eleve->prenom }} {{ $eleve->nom }}</h2>
                <p class="mt-2 text-sm text-white/75">{{ $eleve->classe->nom ?? 'Aucune classe affectée' }}@if ($eleve->annee_scolaire) <span class="px-1 text-[#d9b36c]">·</span> {{ $eleve->annee_scolaire }}@endif</p>
            </div>
            <div class="min-w-36 rounded-lg border border-white/20 bg-white/10 px-5 py-4 sm:text-center">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/65">Statut</p>
                <p class="mt-2 inline-flex rounded-full bg-[#e6c786] px-3 py-1 text-xs font-bold text-[#122f47]">{{ $eleve->statut ?: 'Non renseigné' }}</p>
            </div>
        </div>
    </section>

    <div class="grid gap-5 lg:grid-cols-12">
        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7 lg:col-span-8" aria-labelledby="personal-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Profil</p><h3 id="personal-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations personnelles</h3></div>
            </div>
            <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-xs text-[#788492]">Prénom</dt><dd class="mt-1 break-words text-sm font-semibold text-[#203b50]">{{ $eleve->prenom }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Nom</dt><dd class="mt-1 break-words text-sm font-semibold text-[#203b50]">{{ $eleve->nom }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Genre</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->genre ?: 'Non renseigné' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Date de naissance</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->date_naissance ?: 'Non renseignée' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Lieu de naissance</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->lieu_naissance ?: 'Non renseigné' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Nationalité</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->nationalite ?: 'Non renseignée' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7 lg:col-span-4" aria-labelledby="school-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#fbf3e3] text-sm font-bold text-[#9b772f]">02</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#9b772f]">Parcours</p><h3 id="school-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Scolarité</h3></div>
            </div>
            <dl class="space-y-5">
                <div><dt class="text-xs text-[#788492]">Classe</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->classe->nom ?? 'Non affectée' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Année scolaire</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->annee_scolaire ?: 'Non renseignée' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Date d'inscription</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->date_inscription ?: 'Non renseignée' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7 lg:col-span-5" aria-labelledby="contact-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">03</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Contact</p><h3 id="contact-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Coordonnées de l'élève</h3></div>
            </div>
            <dl class="space-y-5">
                <div><dt class="text-xs text-[#788492]">Adresse e-mail</dt><dd class="mt-1 break-all text-sm font-semibold text-[#203b50]">{{ $eleve->email ?: 'Non renseignée' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Téléphone</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->telephone ?: 'Non renseigné' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7 lg:col-span-7" aria-labelledby="guardian-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#fbf3e3] text-sm font-bold text-[#9b772f]">04</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#9b772f]">Famille</p><h3 id="guardian-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Responsable légal</h3></div>
            </div>
            <dl class="grid gap-x-7 gap-y-5 sm:grid-cols-2">
                <div><dt class="text-xs text-[#788492]">Nom du responsable</dt><dd class="mt-1 break-words text-sm font-semibold text-[#203b50]">{{ $eleve->nom_responsable ?: 'Non renseigné' }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Lien de parenté</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->lien_parente ?: 'Non renseigné' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-[#788492]">Téléphone du responsable</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $eleve->telephone_responsable ?: 'Non renseigné' }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="mt-7 rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="account-title">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#2e8c84]">Accès élève</p>
        <h2 id="account-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Compte de connexion</h2>

        @if (session('success'))
            <p class="mt-4 rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-4 py-3 text-sm text-[#276f68]">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="mt-4 rounded-md border border-[#ead4d0] bg-[#fff8f6] px-4 py-3 text-sm text-[#a95750]">{{ session('error') }}</p>
        @endif

        @if (! $userIdColumnExists)
            <p class="mt-3 text-sm text-[#788492]">La migration nécessaire à la création des comptes élèves reste à appliquer.</p>
        @elseif ($eleve->user)
            <p class="mt-3 text-sm text-[#456175]">Un compte est associé à cette fiche : <strong>{{ $eleve->user->email }}</strong>.</p>
            <form method="POST" action="{{ route('admin.eleves.compte.store', $eleve->id) }}" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#122f47] transition hover:bg-[#f6f1e7]">Renvoyer le lien de définition</button>
            </form>
        @else
            <p class="mt-2 text-sm text-[#788492]">Créez un accès pour cet élève. Un e-mail lui permettra de choisir son mot de passe. Son matricule reste {{ $eleve->identifiant }}.</p>
            <form method="POST" action="{{ route('admin.eleves.compte.store', $eleve->id) }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">E-mail de connexion
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] px-4 text-sm font-normal outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('email')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <div class="sm:col-span-2">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Créer le compte Élève</button>
                </div>
            </form>
        @endif
    </section>

    <footer class="mt-7 flex justify-center sm:justify-end">
        <a href="{{ route('admin.eleves.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:bg-white hover:text-[#2e8c84]"><span aria-hidden="true">←</span> Retour à la liste</a>
    </footer>
</main>
@endsection
