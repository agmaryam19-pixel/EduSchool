<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::all();

        return view('admin.matieres.index', compact('matieres'));
    }

    public function create()
    {
        return view('admin.matieres.create');
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'statut' => ['required', 'string', 'max:255'],
        ]);

        Matiere::create($donnees);

        return redirect()->route('matieres.index')
            ->with('success', 'La matière a été ajoutée avec succès.');
    }

    public function show($id)
    {
        $matiere = Matiere::findOrFail($id);

        return view('admin.matieres.show', compact('matiere'));
    }

    public function edit($id)
    {
        $matiere = Matiere::findOrFail($id);

        return view('admin.matieres.create', compact('matiere'));
    }

    public function update(Request $request, $id)
    {
        $matiere = Matiere::findOrFail($id);

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'statut' => ['required', 'string', 'max:255'],
        ]);

        $matiere->update($donnees);

        return redirect()->route('matieres.index')
            ->with('success', 'La matière a été modifiée avec succès.');
    }

    public function destroy($id)
    {
        $matiere = Matiere::findOrFail($id);

        if (
            $matiere->professeurs()->exists()
            || $matiere->notes()->exists()
            || $matiere->absences()->exists()
            || $matiere->emploisDuTemps()->exists()
        ) {
            return redirect()->route('matieres.index')
                ->with('error', 'Suppression impossible : cette matière est utilisée par des professeurs, notes, absences ou emplois du temps.');
        }

        $matiere->delete();

        return redirect()->route('matieres.index')
            ->with('success', 'La matière a été supprimée avec succès.');
    }
}
