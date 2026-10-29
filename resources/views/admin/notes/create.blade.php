@extends('layouts.admin')

@section('page-title', isset($note) ? 'Modifier une note' : 'Ajouter une note')
@section('page-description', 'Formulaire de note EduSchool.')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    <header class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Administration scolaire</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold leading-none text-[#122f47] sm:text-5xl">{{ isset($note) ? 'Modifier une note' : 'Ajouter une note' }}</h1>
            <p class="mt-3 text-sm text-[#788492]">Renseignez les informations de l’évaluation.</p>
        </div>
        <a href="{{ route('admin.notes.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Retour à la liste</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_18px_45px_#1b334610]" aria-labelledby="note-form-title">
        <div class="border-b border-[#e7e6e1] px-5 py-5 sm:px-8">
            <h2 id="note-form-title" class="font-['Cormorant_Garamond'] text-2xl font-semibold text-[#122f47]">Informations de la note</h2>
            <p class="mt-1 text-xs text-[#788492]">Les champs marqués d’un astérisque sont obligatoires.</p>
        </div>

        <form method="POST" action="{{ isset($note) ? route('admin.notes.update', $note->id) : route('admin.notes.store') }}">
            @csrf
            @if (isset($note))
                @method('PUT')
            @endif
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Élève *
                    <select name="eleve_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner un élève</option>
                        @foreach ($eleves as $eleve)
                            <option value="{{ $eleve->id }}" @selected(old('eleve_id', $note->eleve_id ?? '') == $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} — {{ $eleve->identifiant }}</option>
                        @endforeach
                    </select>
                    @error('eleve_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($eleves->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucun élève n’est enregistré. Ajoutez un élève avant de créer une note.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Matière *
                    <select name="matiere_id" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                        <option value="">Sélectionner une matière</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}" @selected(old('matiere_id', $note->matiere_id ?? '') == $matiere->id)>{{ $matiere->nom }} — {{ $matiere->code }}</option>
                        @endforeach
                    </select>
                    @error('matiere_id')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    @if ($matieres->isEmpty())<span class="mt-1 block text-xs font-normal text-[#788492]">Aucune matière n’est enregistrée. Ajoutez une matière avant de créer une note.</span>@endif
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Note sur 20 *
                    <input type="number" name="note" value="{{ old('note', $note->note ?? '') }}" min="0" max="20" step="0.01" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('note')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Coefficient *
                    <input type="number" name="coefficient" value="{{ old('coefficient', $note->coefficient ?? '1.00') }}" min="0.01" max="999.99" step="0.01" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('coefficient')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Type d’évaluation *
                    <input type="text" name="type_evaluation" value="{{ old('type_evaluation', $note->type_evaluation ?? '') }}" maxlength="255" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('type_evaluation')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d]">Date de l’évaluation *
                    <input type="date" name="date_evaluation" value="{{ old('date_evaluation', $note->date_evaluation ?? '') }}" required class="mt-2 block h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-4 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">
                    @error('date_evaluation')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-semibold text-[#344a5d] sm:col-span-2">Observation <span class="font-normal text-[#788492]">(facultative)</span>
                    <textarea name="observation" rows="4" class="mt-2 block w-full rounded-md border border-[#dfe5e8] bg-white px-4 py-3 text-sm font-normal outline-none transition focus:border-[#2e8c84] focus:ring-2 focus:ring-[#2e8c84]/10">{{ old('observation', $note->observation ?? '') }}</textarea>
                    @error('observation')<span class="mt-1 block text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] px-5 py-5 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('admin.notes.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-6 text-xs font-bold uppercase tracking-wider text-[#456175] transition hover:border-[#2e8c84] hover:text-[#2e8c84]">Annuler</a>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#d9b36c] px-7 text-xs font-bold uppercase tracking-wider text-[#1b3143] transition hover:bg-[#e4c281]">{{ isset($note) ? 'Enregistrer les modifications' : 'Enregistrer la note' }}</button>
            </div>
        </form>
    </section>
</main>
@endsection
