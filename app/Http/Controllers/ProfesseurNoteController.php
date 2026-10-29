<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Professeur;
use App\Notifications\EduSchoolNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProfesseurNoteController extends Controller
{
    public function index()
    {
        $professeur = $this->professeurConnecte();
        $notes = $this->notesAutorisees($professeur)
            ->with(['eleve.classe', 'matiere'])
            ->latest('date_evaluation')
            ->get();

        return view('professeur.notes.index', compact('professeur', 'notes'));
    }

    public function create()
    {
        $professeur = $this->professeurConnecte();
        [$eleves, $matieres] = $this->listesAutorisees($professeur);

        return view('professeur.notes.create', compact('professeur', 'eleves', 'matieres'));
    }

    public function store(Request $request)
    {
        $professeur = $this->professeurConnecte();
        $donnees = $request->validate($this->regles());

        if (! $this->eleveEtMatiereAutorises($professeur, $donnees['eleve_id'], $donnees['matiere_id'])) {
            return back()->withInput()->withErrors([
                'eleve_id' => 'Cet élève et cette matière ne font pas partie de vos séances.',
            ]);
        }

        Note::create($donnees);
        $this->notifierEleve($donnees['eleve_id'], 'Nouvelle note', 'Une nouvelle note a été ajoutée à votre espace scolaire.');

        return redirect()->route('professeur.notes.index')->with('success', 'La note a été ajoutée.');
    }

    public function edit($id)
    {
        $professeur = $this->professeurConnecte();
        $note = $this->notesAutorisees($professeur)->findOrFail($id);
        [$eleves, $matieres] = $this->listesAutorisees($professeur);

        return view('professeur.notes.create', compact('professeur', 'note', 'eleves', 'matieres'));
    }

    public function update(Request $request, $id)
    {
        $professeur = $this->professeurConnecte();
        $note = $this->notesAutorisees($professeur)->findOrFail($id);
        $donnees = $request->validate($this->regles());

        if (! $this->eleveEtMatiereAutorises($professeur, $donnees['eleve_id'], $donnees['matiere_id'])) {
            return back()->withInput()->withErrors([
                'eleve_id' => 'Cet élève et cette matière ne font pas partie de vos séances.',
            ]);
        }

        $ancienEleveId = $note->eleve_id;
        $note->update($donnees);

        if ($note->wasChanged(['eleve_id', 'matiere_id', 'note', 'coefficient', 'type_evaluation', 'date_evaluation', 'observation'])) {
            foreach (array_unique([$ancienEleveId, $donnees['eleve_id']]) as $eleveId) {
                $this->notifierEleve($eleveId, 'Note modifiée', 'Une note de votre espace scolaire a été modifiée.');
            }
        }

        return redirect()->route('professeur.notes.index')->with('success', 'La note a été modifiée.');
    }

    public function destroy($id)
    {
        $professeur = $this->professeurConnecte();
        $this->notesAutorisees($professeur)->findOrFail($id)->delete();

        return redirect()->route('professeur.notes.index')->with('success', 'La note a été supprimée.');
    }

    private function professeurConnecte()
    {
        if (! Schema::hasColumn('professeurs', 'user_id')) {
            abort(503, 'La migration du compte professeur doit être appliquée.');
        }

        return Professeur::where('user_id', auth()->id())->firstOrFail();
    }

    private function notesAutorisees(Professeur $professeur)
    {
        return Note::whereHas('eleve.classe.emploisDuTemps', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id)
                ->whereColumn('emploi_du_temps.matiere_id', 'notes.matiere_id')
                ->whereColumn('emploi_du_temps.annee_scolaire', 'eleves.annee_scolaire')
                ->whereColumn('emploi_du_temps.annee_scolaire', 'classes.annee_scolaire');
        });
    }

    private function listesAutorisees(Professeur $professeur)
    {
        $eleves = Eleve::with('classe')
            ->whereHas('classe.emploisDuTemps', function ($query) use ($professeur) {
                $query->where('professeur_id', $professeur->id)
                    ->whereColumn('emploi_du_temps.annee_scolaire', 'eleves.annee_scolaire')
                    ->whereColumn('emploi_du_temps.annee_scolaire', 'classes.annee_scolaire');
            })
            ->orderBy('nom')->orderBy('prenom')->get();

        $matieres = Matiere::whereHas('emploisDuTemps', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id)
                ->whereHas('classe', function ($classeQuery) {
                    $classeQuery->whereColumn('classes.annee_scolaire', 'emploi_du_temps.annee_scolaire');
                });
        })->orderBy('nom')->get();

        return [$eleves, $matieres];
    }

    private function eleveEtMatiereAutorises(Professeur $professeur, $eleveId, $matiereId)
    {
        return Eleve::whereKey($eleveId)
            ->whereHas('classe.emploisDuTemps', function ($query) use ($professeur, $matiereId) {
                $query->where('professeur_id', $professeur->id)
                    ->where('matiere_id', $matiereId)
                    ->whereColumn('emploi_du_temps.annee_scolaire', 'eleves.annee_scolaire')
                    ->whereColumn('emploi_du_temps.annee_scolaire', 'classes.annee_scolaire');
            })->exists();
    }

    private function notifierEleve($eleveId, $titre, $message)
    {
        $eleve = Eleve::with('user')->find($eleveId);

        if ($eleve && $eleve->user && $eleve->user->role === 'eleve') {
            $eleve->user->notify(new EduSchoolNotification($titre, $message, route('eleve.espace')));
        }
    }

    private function regles()
    {
        return [
            'eleve_id' => ['required', 'exists:eleves,id'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'note' => ['required', 'numeric', 'between:0,20', 'regex:/^\d+(\.\d{1,2})?$/'],
            'coefficient' => ['required', 'numeric', 'gt:0', 'max:999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'type_evaluation' => ['required', 'string', 'max:255'],
            'date_evaluation' => ['required', 'date'],
            'observation' => ['nullable', 'string'],
        ];
    }
}
