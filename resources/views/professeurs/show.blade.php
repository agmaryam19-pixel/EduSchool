@extends('layouts.admin')

@section('page-title', 'Détails du professeur')
@section('page-description', 'Détails d’un professeur EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-7xl px-4 py-7 sm:px-7 lg:px-10 lg:py-10">
    <header class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('professeurs.index') }}" class="mb-5 inline-flex items-center gap-2 text-xs font-semibold text-[#557080] transition hover:text-[#2e8c84]">
                <span aria-hidden="true">←</span> Retour à la liste
            </a>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Équipe pédagogique</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Détails du professeur</h1>
        </div>
        <a href="{{ route('professeurs.edit', $professeur->id) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md bg-[#d9b36c] px-6 text-xs font-bold uppercase tracking-wider text-[#1b3143] shadow-sm transition hover:bg-[#e4c281]">
            Modifier <span aria-hidden="true">→</span>
        </a>
    </header>

    <section class="mb-6 flex flex-col gap-5 rounded-xl bg-[#122f47] p-6 text-white shadow-[0_18px_45px_#1b334620] sm:flex-row sm:items-center sm:justify-between sm:p-8" aria-label="Résumé du professeur">
        <div class="flex items-center gap-5">
            <span class="grid h-16 w-16 shrink-0 place-items-center rounded-full border border-[#d9b36c]/60 bg-white/10 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#e8c985]">
                {{ strtoupper(substr($professeur->prenom, 0, 1) . substr($professeur->nom, 0, 1)) }}
            </span>
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#e8c985]">Profil professeur</p>
                <h2 class="mt-1 font-['Cormorant_Garamond'] text-3xl font-semibold sm:text-4xl">{{ $professeur->prenom }} {{ $professeur->nom }}</h2>
                <p class="mt-1 text-sm text-white/70">{{ $professeur->specialite }}</p>
            </div>
        </div>
        <span class="inline-flex w-fit items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-[#f2d99d]">{{ $professeur->statut }}</span>
    </section>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="identity-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#eaf5f3] text-sm font-bold text-[#2e8c84]">01</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#2e8c84]">Profil</p><h3 id="identity-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations personnelles</h3></div>
            </div>
            <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                <div><dt class="text-xs text-[#788492]">Prénom</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->prenom }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Nom</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->nom }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Spécialité</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->specialite }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Statut</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->statut }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="contact-title">
            <div class="mb-6 flex items-center gap-3 border-b border-[#eeeae1] pb-4">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#fbf3e3] text-sm font-bold text-[#9b772f]">02</span>
                <div><p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#9b772f]">Coordonnées</p><h3 id="contact-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Contact et matière</h3></div>
            </div>
            <dl class="space-y-5">
                <div><dt class="text-xs text-[#788492]">E-mail</dt><dd class="mt-1 break-all text-sm font-semibold text-[#203b50]">{{ $professeur->email }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Téléphone</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->telephone }}</dd></div>
                <div><dt class="text-xs text-[#788492]">Matière</dt><dd class="mt-1 text-sm font-semibold text-[#203b50]">{{ $professeur->matiere->nom ?? 'Non attribuée' }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="mt-7 rounded-xl border border-[#e7e6e1] bg-white p-5 shadow-[0_10px_30px_#1b334610] sm:p-7" aria-labelledby="account-title">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#2e8c84]">Accès professeur</p>
        <h2 id="account-title" class="mt-1 font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Compte de connexion</h2>

        @if (session('success'))
            <p class="mt-4 rounded-md border border-[#bcd9d3] bg-[#f5faf9] px-4 py-3 text-sm text-[#276f68]">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="mt-4 rounded-md border border-[#ead4d0] bg-[#fff8f6] px-4 py-3 text-sm text-[#a95750]">{{ session('error') }}</p>
        @endif

        @if (! $userIdColumnExists)
            <p class="mt-3 text-sm text-[#788492]">La migration nécessaire à la création des comptes professeurs reste à appliquer.</p>
        @elseif ($professeur->user)
            <p class="mt-3 text-sm text-[#456175]">Un compte est associé à cette fiche : <strong>{{ $professeur->user->email }}</strong>.</p>
            <form method="POST" action="{{ route('professeurs.compte.store', $professeur->id) }}" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#122f47] transition hover:bg-[#f6f1e7]">Renvoyer le lien de définition</button>
            </form>
        @else
            <p class="mt-2 text-sm text-[#788492]">Créez un accès pour ce professeur. Un e-mail lui permettra de choisir son mot de passe. Son e-mail professionnel reste indépendant de l’e-mail du compte.</p>
            <form method="POST" action="{{ route('professeurs.compte.store', $professeur->id) }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">E-mail de connexion
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] px-4 text-sm font-normal outline-none focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('email')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <div class="sm:col-span-2">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-5 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Créer le compte professeur</button>
                </div>
            </form>
        @endif
    </section>

    <footer class="mt-7 flex justify-center sm:justify-end">
        <a href="{{ route('professeurs.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md px-4 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:bg-white hover:text-[#2e8c84]"><span aria-hidden="true">←</span> Retour à la liste</a>
    </footer>
</main>
@endsection
