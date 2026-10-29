@extends('layouts.admin')

@section('page-title', isset($absence) ? 'Modifier une absence' : 'Enregistrer une absence')
@section('page-description', 'Formulaire d’absence EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ isset($absence) ? 'Modifier une absence' : 'Enregistrer une absence' }}</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez l’élève, la matière et la période d’absence.</p>
        </div>
        <a href="{{ route('admin.absences.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="absence-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="absence-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de l’absence</h2>
            <p class="mt-1 text-xs text-[#788492]">Les champs marqués d’un astérisque sont obligatoires.</p>
        </div>

        <form method="POST" action="{{ isset($absence) ? route('admin.absences.update', $absence->id) : route('admin.absences.store') }}">
            @csrf
            @if (isset($absence))
                @method('PUT')
            @endif
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
                <label class="block text-sm font-semibold text-[#344a5d]">Élève *
                    <select name="eleve_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner un élève</option>
                        @foreach ($eleves as $eleve)
                            <option value="{{ $eleve->id }}" @selected(old('eleve_id', $absence->eleve_id ?? '') == $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} — {{ $eleve->identifiant }}</option>
                        @endforeach
                    </select>
                    @error('eleve_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($eleves->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucun élève n’est enregistré. Ajoutez-en un avant de saisir une absence.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Matière *
                    <select name="matiere_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner une matière</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}" @selected(old('matiere_id', $absence->matiere_id ?? '') == $matiere->id)>{{ $matiere->nom }} — {{ $matiere->code }}</option>
                        @endforeach
                    </select>
                    @error('matiere_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($matieres->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucune matière n’est enregistrée. Ajoutez-en une avant de saisir une absence.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Date de l’absence *
                    <input type="date" name="date_absence" value="{{ old('date_absence', $absence->date_absence ?? '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('date_absence')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Statut *
                    <select name="statut" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner un statut</option>
                        @foreach ($statuts as $statut)
                            <option value="{{ $statut }}" @selected(old('statut', $absence->statut ?? 'En attente') === $statut)>{{ $statut }}</option>
                        @endforeach
                    </select>
                    @error('statut')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Heure de début *
                    <input type="time" name="heure_debut" value="{{ old('heure_debut', isset($absence) ? substr($absence->heure_debut, 0, 5) : '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('heure_debut')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Heure de fin *
                    <input type="time" name="heure_fin" value="{{ old('heure_fin', isset($absence) ? substr($absence->heure_fin, 0, 5) : '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('heure_fin')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Motif <span class="font-normal text-[#788492]">(facultatif)</span>
                    <input type="text" name="motif" value="{{ old('motif', $absence->motif ?? '') }}" maxlength="255" class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('motif')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Observation <span class="font-normal text-[#788492]">(facultative)</span>
                    <textarea name="observation" rows="4" class="mt-2 block w-full rounded-md border border-[#dfe5e8] bg-white px-4 py-3 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">{{ old('observation', $absence->observation ?? '') }}</textarea>
                    @error('observation')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('admin.absences.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">{{ isset($absence) ? 'Enregistrer les modifications' : 'Enregistrer l’absence' }}</button>
            </div>
        </form>
    </section>
</main>
@endsection
