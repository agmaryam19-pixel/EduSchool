<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::withCount('eleves')->orderBy('nom')->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'string', 'max:255'],
            'salle' => ['required', 'string', 'max:255'],
            'annee_scolaire' => ['required', 'string', 'max:255'],
        ]);

        Classe::create($donnees);

        return redirect()->route('admin.classes.index')
            ->with('success', 'La classe a été ajoutée avec succès.');
    }

    public function show($id)
    {
        $classe = Classe::with('eleves')->findOrFail($id);

        return view('admin.classes.show', compact('classe'));
    }

    public function edit($id)
    {
        $classe = Classe::findOrFail($id);

        return view('admin.classes.create', compact('classe'));
    }

    public function update(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'string', 'max:255'],
            'salle' => ['required', 'string', 'max:255'],
            'annee_scolaire' => ['required', 'string', 'max:255'],
        ]);

        $classe->update($donnees);

        return redirect()->route('admin.classes.index')
            ->with('success', 'La classe a été modifiée avec succès.');
    }

    public function destroy($id)
    {
        $classe = Classe::findOrFail($id);

        if ($classe->eleves()->exists()) {
            return redirect()->route('admin.classes.index')
                ->with('error', 'Cette classe contient encore des élèves. Réaffectez-les avant de la supprimer.');
        }

        if ($classe->emploisDuTemps()->exists()) {
            return redirect()->route('admin.classes.index')
                ->with('error', 'Cette classe est utilisée dans un emploi du temps. Modifiez cet emploi du temps avant de la supprimer.');
        }

        $classe->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'La classe a été supprimée avec succès.');
    }
}
