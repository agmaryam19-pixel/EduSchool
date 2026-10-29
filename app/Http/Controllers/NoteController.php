<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::with(['eleve.classe', 'matiere'])->latest()->get();

        return view('admin.notes.index', compact('notes'));
    }

    public function create()
    {
        $eleves = Eleve::orderBy('nom')->orderBy('prenom')->get();
        $matieres = Matiere::orderBy('nom')->get();

        return view('admin.notes.create', compact('eleves', 'matieres'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'eleve_id' => ['required', 'exists:eleves,id'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'note' => ['required', 'numeric', 'between:0,20', 'regex:/^\d+(\.\d{1,2})?$/'],
            'coefficient' => ['required', 'numeric', 'gt:0', 'max:999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'type_evaluation' => ['required', 'string', 'max:255'],
            'date_evaluation' => ['required', 'date'],
            'observation' => ['nullable', 'string'],
        ]);

        Note::create($donnees);

        return redirect()->route('admin.notes.index')->with('success', 'La note a été ajoutée avec succès.');
    }

    public function show($id)
    {
        $note = Note::with(['eleve.classe', 'matiere'])->findOrFail($id);

        return view('admin.notes.show', compact('note'));
    }

    public function edit($id)
    {
        $note = Note::findOrFail($id);
        $eleves = Eleve::orderBy('nom')->orderBy('prenom')->get();
        $matieres = Matiere::orderBy('nom')->get();

        return view('admin.notes.create', compact('note', 'eleves', 'matieres'));
    }

    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);

        $donnees = $request->validate([
            'eleve_id' => ['required', 'exists:eleves,id'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'note' => ['required', 'numeric', 'between:0,20', 'regex:/^\d+(\.\d{1,2})?$/'],
            'coefficient' => ['required', 'numeric', 'gt:0', 'max:999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'type_evaluation' => ['required', 'string', 'max:255'],
            'date_evaluation' => ['required', 'date'],
            'observation' => ['nullable', 'string'],
        ]);

        $note->update($donnees);

        return redirect()->route('admin.notes.index')->with('success', 'La note a été modifiée avec succès.');
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route('admin.notes.index')->with('success', 'La note a été supprimée avec succès.');
    }
}
