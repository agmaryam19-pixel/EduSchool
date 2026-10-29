@extends('layouts.admin')

@section('page-title', 'Modifier un professeur')
@section('page-description', 'Modifier les informations d’un professeur EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Équipe pédagogique</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">Modifier un professeur</h1>
            <p class="mt-3 text-sm text-[#788492]">Mettez à jour ses informations et sa matière.</p>
        </div>
        <a href="{{ route('professeurs.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="professor-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="professor-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations du professeur</h2>
            <p class="mt-1 text-xs text-[#788492]">Les informations actuelles sont affichées dans les champs.</p>
        </div>

        <form method="POST" action="{{ route('professeurs.update', $professeur->id) }}">
            @csrf
            @method('PUT')
            <div class="space-y-8 p-5 sm:p-8">
                <section>
                    <div class="mb-5 border-l-2 border-[#d9b36c] pl-4">
                        <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold text-[#122f47]">Identité et coordonnées</h3>
                        <p class="mt-1 text-xs text-[#788492]">Informations personnelles et professionnelles</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-[#344a5d]">Prénom *
                            <input type="text" name="prenom" value="{{ old('prenom', $professeur->prenom) }}" autocomplete="given-name" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('prenom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d]">Nom *
                            <input type="text" name="nom" value="{{ old('nom', $professeur->nom) }}" autocomplete="family-name" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('nom')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d]">E-mail *
                            <input type="email" name="email" value="{{ old('email', $professeur->email) }}" autocomplete="email" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('email')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d]">Téléphone *
                            <input type="tel" name="telephone" value="{{ old('telephone', $professeur->telephone) }}" autocomplete="tel" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('telephone')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d]">Spécialité *
                            <input type="text" name="specialite" value="{{ old('specialite', $professeur->specialite) }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('specialite')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d]">Statut *
                            <input type="text" name="statut" value="{{ old('statut', $professeur->statut) }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                            @error('statut')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Matière (facultatif)
                            <select name="matiere_id" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                                <option value="" @selected(old('matiere_id', $professeur->matiere_id) == null)>Aucune matière attribuée</option>
                                @foreach ($matieres as $matiere)
                                    <option value="{{ $matiere->id }}" @selected(old('matiere_id', $professeur->matiere_id) == $matiere->id)>{{ $matiere->nom }}</option>
                                @endforeach
                            </select>
                            @if ($matieres->isEmpty())
                                <span class="mt-2 block text-xs font-normal text-[#8b6b2d]">Aucune matière n’est enregistrée. Vous pouvez laisser ce champ sans attribution.</span>
                            @endif
                            @error('matiere_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                        </label>
                    </div>
                </section>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('professeurs.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">Enregistrer les modifications</button>
            </div>
        </form>
    </section>
</main>
@endsection
