@extends('layouts.admin')

@section('page-title', isset($classe) ? 'Modifier une classe' : 'Ajouter une classe')
@section('page-description', 'Gestion scolaire EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Organisation scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ isset($classe) ? 'Modifier une classe' : 'Ajouter une classe' }}</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez les informations de la classe.</p>
        </div>
        <a href="{{ route('admin.classes.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    @if ($errors->any())
        <div role="alert" class="mb-5 border border-[#ead4d0] border-l-4 border-l-[#b85c55] bg-white px-5 py-4 text-sm text-[#9c4540]">Veuillez vérifier les champs signalés.</div>
    @endif

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de la classe</h2>
            <p class="mt-1 text-xs text-[#788492]">Tous les champs sont obligatoires.</p>
        </div>
        <form method="POST" action="{{ isset($classe) ? route('admin.classes.update', $classe->id) : route('admin.classes.store') }}">
            @csrf
            @isset($classe) @method('PUT') @endisset
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
                <label class="block text-sm font-semibold text-[#344a5d]">Nom de la classe *
                    <input type="text" name="nom" value="{{ old('nom', $classe->nom ?? '') }}" required maxlength="255" placeholder="Ex. 6ème A" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('nom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold text-[#344a5d]">Niveau scolaire *
                    <input type="text" name="niveau" value="{{ old('niveau', $classe->niveau ?? '') }}" required maxlength="255" placeholder="Ex. Collège" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('niveau')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold text-[#344a5d]">Salle *
                    <input type="text" name="salle" value="{{ old('salle', $classe->salle ?? '') }}" required maxlength="255" placeholder="Ex. Salle 12" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('salle')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold text-[#344a5d]">Année scolaire *
                    <input type="text" name="annee_scolaire" value="{{ old('annee_scolaire', $classe->annee_scolaire ?? '') }}" required maxlength="255" placeholder="Ex. 2026-2027" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('annee_scolaire')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('admin.classes.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">{{ isset($classe) ? 'Enregistrer les modifications' : 'Enregistrer' }}</button>
            </div>
        </form>
    </section>
</main>
@endsection
