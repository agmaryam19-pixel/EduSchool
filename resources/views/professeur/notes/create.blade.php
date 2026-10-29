@extends('layouts.space')

@section('title', isset($note) ? 'Modifier une note' : 'Ajouter une note')
@section('space-name', 'Espace professeur')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @include('shared.space-header', [
        'spaceLabel' => 'Espace professeur',
        'firstName' => $professeur->prenom,
        'fullName' => $professeur->prenom . ' ' . $professeur->nom,
        'subtitle' => 'Notes de vos classes et matières.',
        'links' => [
            ['label' => 'Mon espace', 'href' => route('professeur.espace')],
            ['label' => 'Mes notes', 'href' => route('professeur.notes.index')],
            ['label' => 'Mes absences', 'href' => route('professeur.absences.index')],
        ],
    ])

    <header class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Espace professeur</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ isset($note) ? 'Modifier une note' : 'Ajouter une note' }}</h1>
    </header>

    <form method="POST" action="{{ isset($note) ? route('professeur.notes.update', $note->id) : route('professeur.notes.store') }}" class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        @csrf
        @if (isset($note)) @method('PUT') @endif
        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
            <label class="text-sm font-semibold text-[#344a5d]">Élève
                <select name="eleve_id" required class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-3 font-normal">
                    <option value="">Sélectionner un élève</option>
                    @foreach ($eleves as $eleve)
                        <option value="{{ $eleve->id }}" @selected(old('eleve_id', $note->eleve_id ?? '') == $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} — {{ $eleve->classe->nom ?? 'Classe inconnue' }}</option>
                    @endforeach
                </select>
                @error('eleve_id')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Matière
                <select name="matiere_id" required class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-3 font-normal">
                    <option value="">Sélectionner une matière</option>
                    @foreach ($matieres as $matiere)
                        <option value="{{ $matiere->id }}" @selected(old('matiere_id', $note->matiere_id ?? '') == $matiere->id)>{{ $matiere->nom }}</option>
                    @endforeach
                </select>
                @error('matiere_id')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Note sur 20
                <input type="number" name="note" min="0" max="20" step="0.01" required value="{{ old('note', $note->note ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('note')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Coefficient
                <input type="number" name="coefficient" min="0.01" max="999.99" step="0.01" required value="{{ old('coefficient', $note->coefficient ?? '1.00') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('coefficient')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Type d’évaluation
                <input type="text" name="type_evaluation" maxlength="255" required value="{{ old('type_evaluation', $note->type_evaluation ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('type_evaluation')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Date d’évaluation
                <input type="date" name="date_evaluation" required value="{{ old('date_evaluation', $note->date_evaluation ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('date_evaluation')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d] sm:col-span-2">Observation (facultative)
                <textarea name="observation" rows="3" class="mt-2 w-full rounded-md border border-[#dfe5e8] px-3 py-2 font-normal">{{ old('observation', $note->observation ?? '') }}</textarea>
                @error('observation')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>
        <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] p-5 sm:flex-row sm:justify-end sm:px-8">
            <a href="{{ route('professeur.notes.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase text-[#456175]">Annuler</a>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-6 text-xs font-bold uppercase text-[#1b3143]">{{ isset($note) ? 'Enregistrer les modifications' : 'Enregistrer la note' }}</button>
        </div>
    </form>
</main>
@endsection
