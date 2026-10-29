@extends('layouts.admin')

@section('page-title', isset($matiere) ? 'Modifier une matière' : 'Ajouter une matière')
@section('page-description', 'Formulaire de matière EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ isset($matiere) ? 'Modifier une matière' : 'Ajouter une matière' }}</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez les informations de la matière.</p>
        </div>
        <a href="{{ route('matieres.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="subject-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="subject-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de la matière</h2>
            <p class="mt-1 text-xs text-[#788492]">Les champs marqués d’un astérisque sont obligatoires.</p>
        </div>

        <form method="POST" action="{{ isset($matiere) ? route('matieres.update', $matiere->id) : route('matieres.store') }}">
            @csrf
            @if (isset($matiere))
                @method('PUT')
            @endif
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
                <label class="block text-sm font-semibold text-[#344a5d]">Nom *
                    <input type="text" name="nom" value="{{ old('nom', $matiere->nom ?? '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('nom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Code *
                    <input type="text" name="code" value="{{ old('code', $matiere->code ?? '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('code')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Description <span class="font-normal text-[#788492]">(facultative)</span>
                    <textarea name="description" rows="4" class="mt-2 block w-full rounded-md border border-[#dfe5e8] bg-white px-4 py-3 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">{{ old('description', $matiere->description ?? '') }}</textarea>
                    @error('description')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Statut *
                    <input type="text" name="statut" value="{{ old('statut', $matiere->statut ?? 'Actif') }}" placeholder="Ex. Actif" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    <span class="mt-2 block text-xs font-normal text-[#788492]">« Actif » est la valeur utilisée dans les autres formulaires du projet.</span>
                    @error('statut')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('matieres.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">{{ isset($matiere) ? 'Enregistrer les modifications' : 'Enregistrer' }}</button>
            </div>
        </form>
    </section>
</main>
@endsection
