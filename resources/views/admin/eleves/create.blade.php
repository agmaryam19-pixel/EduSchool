@extends('layouts.admin')

@section('page-title', 'Ajouter un élève')
@section('page-description', 'Formulaire d’ajout d’un élève EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Dossier élève</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Ajouter un élève</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez les informations personnelles, scolaires et familiales.</p>
        </div>
        <a href="{{ route('admin.eleves.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="student-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="student-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de l’élève</h2>
            <p class="mt-1 text-xs text-[#788492]">Les champs marqués d’un astérisque sont obligatoires.</p>
        </div>

        <form method="POST" action="{{ route('admin.eleves.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-8 p-5 sm:p-8">
                <section class="border-b border-[#e7e6e1] pb-8">
                    <div class="mb-5 border-l-2 border-[#d9b36c] pl-4">
                        <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Identité de l’élève</h3>
                        <p class="mt-1 text-xs text-[#788492]">Informations personnelles et photo</p>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-[#344a5d]">Prénom *<input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Prénom de l’élève" autocomplete="given-name" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('prenom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Nom *<input type="text" name="nom" value="{{ old('nom') }}" placeholder="Nom de l’élève" autocomplete="family-name" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('nom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Date de naissance *<input type="date" name="date_naissance" value="{{ old('date_naissance') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('date_naissance')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Lieu de naissance<input type="text" name="lieu_naissance" value="{{ old('lieu_naissance') }}" placeholder="Ville de naissance" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Genre *<select name="genre" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"><option value="">Sélectionner le genre</option><option value="Féminin" @selected(old('genre') === 'Féminin')>Féminin</option><option value="Masculin" @selected(old('genre') === 'Masculin')>Masculin</option></select>@error('genre')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Nationalité<input type="text" name="nationalite" value="{{ old('nationalite') }}" placeholder="Nationalité" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                        <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Photo de l’élève<input type="file" name="photo" accept="image/*" class="mt-2 block w-full rounded-md border border-[#dfe5e8] bg-white px-3 py-3 text-sm font-normal text-[#788492] file:mr-4 file:border-0 file:bg-[#f6f1e7] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#456175]">@error('photo')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                    </div>
                </section>

                <section class="border-b border-[#e7e6e1] pb-8">
                    <div class="mb-5 border-l-2 border-[#d9b36c] pl-4">
                        <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Scolarité</h3>
                        <p class="mt-1 text-xs text-[#788492]">Classe et dates de scolarisation</p>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <label class="block text-sm font-semibold text-[#344a5d]">Classe<select name="classe_id" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"><option value="">Sélectionner une classe</option>@foreach ($classes as $classe)<option value="{{ $classe->id }}" @selected(old('classe_id') == $classe->id)>{{ $classe->nom }}</option>@endforeach</select>@error('classe_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Année scolaire *<input type="text" name="annee_scolaire" value="{{ old('annee_scolaire') }}" placeholder="Ex. 2025–2026" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('annee_scolaire')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Date d’inscription *<input type="date" name="date_inscription" value="{{ old('date_inscription') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('date_inscription')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                    </div>
                </section>

                <section>
                    <div class="mb-5 border-l-2 border-[#d9b36c] pl-4">
                        <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Coordonnées et responsable légal</h3>
                        <p class="mt-1 text-xs text-[#788492]">Moyens de contact de l’élève et de sa famille</p>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-[#344a5d]">E-mail<input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse e-mail" autocomplete="email" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">@error('email')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Téléphone<input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="Numéro de téléphone" autocomplete="tel" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Nom du responsable légal<input type="text" name="nom_responsable" value="{{ old('nom_responsable') }}" placeholder="Nom complet du responsable" autocomplete="name" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                        <label class="block text-sm font-semibold text-[#344a5d]">Lien de parenté<input type="text" name="lien_parente" value="{{ old('lien_parente') }}" placeholder="Ex. mère, père, tuteur" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                        <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Téléphone du responsable légal<input type="tel" name="telephone_responsable" value="{{ old('telephone_responsable') }}" placeholder="Numéro de téléphone" autocomplete="tel" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10"></label>
                    </div>
                </section>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('admin.eleves.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Enregistrer</button>
            </div>
        </form>
    </section>
</main>
@endsection
