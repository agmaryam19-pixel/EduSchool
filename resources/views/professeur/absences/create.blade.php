@extends('layouts.space')

@section('title', isset($absence) ? 'Modifier une absence' : 'Enregistrer une absence')
@section('space-name', 'Espace professeur')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-8 sm:px-7 lg:px-10 lg:py-12">
    @include('shared.space-header', [
        'spaceLabel' => 'Espace professeur',
        'firstName' => $professeur->prenom,
        'fullName' => $professeur->prenom . ' ' . $professeur->nom,
        'subtitle' => 'Absences de vos classes et matières.',
        'links' => [
            ['label' => 'Mon espace', 'href' => route('professeur.espace')],
            ['label' => 'Mes notes', 'href' => route('professeur.notes.index')],
            ['label' => 'Mes absences', 'href' => route('professeur.absences.index')],
        ],
    ])

    <header class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-[#2e8c84]">Espace professeur</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-[#122f47]">{{ isset($absence) ? 'Modifier une absence' : 'Enregistrer une absence' }}</h1>
    </header>

    <form method="POST" action="{{ isset($absence) ? route('professeur.absences.update', $absence->id) : route('professeur.absences.store') }}" class="overflow-hidden rounded-xl border border-[#e7e6e1] bg-white shadow-[0_10px_30px_#1b334610]">
        @csrf
        @if (isset($absence)) @method('PUT') @endif
        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-8">
            <label class="text-sm font-semibold text-[#344a5d]">Élève
                <select name="eleve_id" required class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-3 font-normal">
                    <option value="">Sélectionner un élève</option>
                    @foreach ($eleves as $eleve)
                        <option value="{{ $eleve->id }}" @selected(old('eleve_id', $absence->eleve_id ?? '') == $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} — {{ $eleve->classe->nom ?? 'Classe inconnue' }}</option>
                    @endforeach
                </select>
                @error('eleve_id')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Matière
                <select name="matiere_id" required class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-3 font-normal">
                    <option value="">Sélectionner une matière</option>
                    @foreach ($matieres as $matiere)
                        <option value="{{ $matiere->id }}" @selected(old('matiere_id', $absence->matiere_id ?? '') == $matiere->id)>{{ $matiere->nom }}</option>
                    @endforeach
                </select>
                @error('matiere_id')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Date de l’absence
                <input type="date" name="date_absence" required value="{{ old('date_absence', $absence->date_absence ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('date_absence')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Statut
                <select name="statut" required class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] bg-white px-3 font-normal">
                    @foreach ($statuts as $statut)
                        <option value="{{ $statut }}" @selected(old('statut', $absence->statut ?? 'En attente') === $statut)>{{ $statut }}</option>
                    @endforeach
                </select>
                @error('statut')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Heure de début
                <input type="time" name="heure_debut" required value="{{ old('heure_debut', isset($absence) ? substr($absence->heure_debut, 0, 5) : '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('heure_debut')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d]">Heure de fin
                <input type="time" name="heure_fin" required value="{{ old('heure_fin', isset($absence) ? substr($absence->heure_fin, 0, 5) : '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('heure_fin')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d] sm:col-span-2">Motif (facultatif)
                <input type="text" name="motif" maxlength="255" value="{{ old('motif', $absence->motif ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-[#dfe5e8] px-3 font-normal">
                @error('motif')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold text-[#344a5d] sm:col-span-2">Observation (facultative)
                <textarea name="observation" rows="3" class="mt-2 w-full rounded-md border border-[#dfe5e8] px-3 py-2 font-normal">{{ old('observation', $absence->observation ?? '') }}</textarea>
                @error('observation')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>
        <div class="flex flex-col-reverse gap-3 border-t border-[#e7e6e1] bg-[#fbfaf7] p-5 sm:flex-row sm:justify-end sm:px-8">
            <a href="{{ route('professeur.absences.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-[#cbd2d5] bg-white px-5 text-xs font-bold uppercase text-[#456175]">Annuler</a>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#d9b36c] px-6 text-xs font-bold uppercase text-[#1b3143]">{{ isset($absence) ? 'Enregistrer les modifications' : 'Enregistrer l’absence' }}</button>
        </div>
    </form>
</main>
@endsection
