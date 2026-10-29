<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Matiere;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    private $statuts = ['En attente', 'Justifiée', 'Non justifiée'];

    public function index()
    {
        $absences = Absence::with(['eleve.classe', 'matiere'])->latest()->get();

        return view('admin.absences.index', compact('absences'));
    }

    public function create()
    {
        $eleves = Eleve::orderBy('nom')->orderBy('prenom')->get();
        $matieres = Matiere::orderBy('nom')->get();
        $statuts = $this->statuts;

        return view('admin.absences.create', compact('eleves', 'matieres', 'statuts'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles(), $this->messages());

        Absence::create($donnees);

        return redirect()->route('admin.absences.index')->with('success', 'L’absence a été enregistrée avec succès.');
    }

    public function show($id)
    {
        $absence = Absence::with(['eleve.classe', 'matiere'])->findOrFail($id);

        return view('admin.absences.show', compact('absence'));
    }

    public function edit($id)
    {
        $absence = Absence::findOrFail($id);
        $eleves = Eleve::orderBy('nom')->orderBy('prenom')->get();
        $matieres = Matiere::orderBy('nom')->get();
        $statuts = $this->statuts;

        return view('admin.absences.create', compact('absence', 'eleves', 'matieres', 'statuts'));
    }

    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);
        $donnees = $request->validate($this->regles(), $this->messages());

        $absence->update($donnees);

        return redirect()->route('admin.absences.index')->with('success', 'L’absence a été modifiée avec succès.');
    }

    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return redirect()->route('admin.absences.index')->with('success', 'L’absence a été supprimée avec succès.');
    }

    private function regles()
    {
        return [
            'eleve_id' => ['required', 'exists:eleves,id'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'date_absence' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'motif' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', 'in:En attente,Justifiée,Non justifiée'],
            'observation' => ['nullable', 'string'],
        ];
    }

    private function messages()
    {
        return [
            'eleve_id.required' => 'Veuillez sélectionner un élève.',
            'eleve_id.exists' => 'L’élève sélectionné n’existe pas.',
            'matiere_id.required' => 'Veuillez sélectionner une matière.',
            'matiere_id.exists' => 'La matière sélectionnée n’existe pas.',
            'date_absence.required' => 'Veuillez indiquer la date de l’absence.',
            'date_absence.date' => 'La date de l’absence n’est pas valide.',
            'heure_debut.required' => 'Veuillez indiquer l’heure de début.',
            'heure_debut.date_format' => 'L’heure de début doit être au format heure et minutes.',
            'heure_fin.required' => 'Veuillez indiquer l’heure de fin.',
            'heure_fin.date_format' => 'L’heure de fin doit être au format heure et minutes.',
            'heure_fin.after' => 'L’heure de fin doit être après l’heure de début.',
            'motif.max' => 'Le motif ne peut pas dépasser 255 caractères.',
            'statut.required' => 'Veuillez sélectionner un statut.',
            'statut.in' => 'Le statut sélectionné n’est pas valide.',
        ];
    }
}
