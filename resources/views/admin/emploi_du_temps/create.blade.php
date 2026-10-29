@extends('layouts.admin')

@section('page-title', isset($seance) ? 'Modifier une séance' : 'Ajouter une séance')
@section('page-description', 'Formulaire de séance EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ isset($seance) ? 'Modifier une séance' : 'Ajouter une séance' }}</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez la classe, le cours et son horaire.</p>
        </div>
        <a href="{{ route('admin.emploi-du-temps.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour au planning</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="schedule-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="schedule-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de la séance</h2>
            <p class="mt-1 text-xs text-[#788492]">Tous les champs sont obligatoires.</p>
        </div>

        <form method="POST" action="{{ isset($seance) ? route('admin.emploi-du-temps.update', $seance->id) : route('admin.emploi-du-temps.store') }}">
            @csrf
            @if (isset($seance))
                @method('PUT')
            @endif
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
                <label class="block text-sm font-semibold text-[#344a5d]">Classe *
                    <select name="classe_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner une classe</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" @selected(old('classe_id', $seance->classe_id ?? '') == $classe->id)>{{ $classe->nom }} — {{ $classe->niveau }}</option>
                        @endforeach
                    </select>
                    @error('classe_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($classes->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucune classe n’est enregistrée.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Matière *
                    <select name="matiere_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner une matière</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}" @selected(old('matiere_id', $seance->matiere_id ?? '') == $matiere->id)>{{ $matiere->nom }} — {{ $matiere->code }}</option>
                        @endforeach
                    </select>
                    @error('matiere_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($matieres->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucune matière n’est enregistrée.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Professeur *
                    <select name="professeur_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner un professeur</option>
                        @foreach ($professeurs as $professeur)
                            <option value="{{ $professeur->id }}" @selected(old('professeur_id', $seance->professeur_id ?? '') == $professeur->id)>{{ $professeur->prenom }} {{ $professeur->nom }}</option>
                        @endforeach
                    </select>
                    @error('professeur_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($professeurs->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucun professeur n’est enregistré.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Jour *
                    <select name="jour" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner un jour</option>
                        @foreach ($jours as $jour)
                            <option value="{{ $jour }}" @selected(old('jour', $seance->jour ?? '') === $jour)>{{ $jour }}</option>
                        @endforeach
                    </select>
                    @error('jour')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Heure de début *
                    <input type="time" name="heure_debut" value="{{ old('heure_debut', isset($seance) ? substr($seance->heure_debut, 0, 5) : '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('heure_debut')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Heure de fin *
                    <input type="time" name="heure_fin" value="{{ old('heure_fin', isset($seance) ? substr($seance->heure_fin, 0, 5) : '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('heure_fin')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Salle *
                    <input type="text" name="salle" value="{{ old('salle', $seance->salle ?? '') }}" maxlength="255" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('salle')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Année scolaire *
                    <input type="text" name="annee_scolaire" value="{{ old('annee_scolaire', $seance->annee_scolaire ?? '') }}" maxlength="255" placeholder="Ex. 2025-2026" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('annee_scolaire')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('admin.emploi-du-temps.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">{{ isset($seance) ? 'Enregistrer les modifications' : 'Enregistrer la séance' }}</button>
            </div>
        </form>
    </section>
</main>
@endsection
