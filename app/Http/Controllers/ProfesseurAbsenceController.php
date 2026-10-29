<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Professeur;
use App\Notifications\EduSchoolNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProfesseurAbsenceController extends Controller
{
    private $statuts = ['En attente', 'Justifiée', 'Non justifiée'];

    public function index()
    {
        $professeur = $this->professeurConnecte();
        $absences = $this->absencesAutorisees($professeur)
            ->with(['eleve.classe', 'matiere'])
            ->latest('date_absence')
            ->get();

        return view('professeur.absences.index', compact('professeur', 'absences'));
    }

    public function create()
    {
        $professeur = $this->professeurConnecte();
        [$eleves, $matieres] = $this->listesAutorisees($professeur);
        $statuts = $this->statuts;

        return view('professeur.absences.create', compact('professeur', 'eleves', 'matieres', 'statuts'));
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

        Absence::create($donnees);
        $this->notifierEleve($donnees['eleve_id'], 'Nouvelle absence', 'Une absence a été enregistrée dans votre espace scolaire.');

        return redirect()->route('professeur.absences.index')->with('success', 'L’absence a été enregistrée.');
    }

    public function edit($id)
    {
        $professeur = $this->professeurConnecte();
        $absence = $this->absencesAutorisees($professeur)->findOrFail($id);
        [$eleves, $matieres] = $this->listesAutorisees($professeur);
        $statuts = $this->statuts;

        return view('professeur.absences.create', compact('professeur', 'absence', 'eleves', 'matieres', 'statuts'));
    }

    public function update(Request $request, $id)
    {
        $professeur = $this->professeurConnecte();
        $absence = $this->absencesAutorisees($professeur)->findOrFail($id);
        $donnees = $request->validate($this->regles());

        if (! $this->eleveEtMatiereAutorises($professeur, $donnees['eleve_id'], $donnees['matiere_id'])) {
            return back()->withInput()->withErrors([
                'eleve_id' => 'Cet élève et cette matière ne font pas partie de vos séances.',
            ]);
        }

        $ancienEleveId = $absence->eleve_id;
        $absence->update($donnees);

        if ($absence->wasChanged(['eleve_id', 'matiere_id', 'date_absence', 'heure_debut', 'heure_fin', 'motif', 'statut', 'observation'])) {
            foreach (array_unique([$ancienEleveId, $donnees['eleve_id']]) as $eleveId) {
                $this->notifierEleve($eleveId, 'Absence modifiée', 'Une absence de votre espace scolaire a été modifiée.');
            }
        }

        return redirect()->route('professeur.absences.index')->with('success', 'L’absence a été modifiée.');
    }

    public function destroy($id)
    {
        $professeur = $this->professeurConnecte();
        $this->absencesAutorisees($professeur)->findOrFail($id)->delete();

        return redirect()->route('professeur.absences.index')->with('success', 'L’absence a été supprimée.');
    }

    private function professeurConnecte()
    {
        if (! Schema::hasColumn('professeurs', 'user_id')) {
            abort(503, 'La migration du compte professeur doit être appliquée.');
        }

        return Professeur::where('user_id', auth()->id())->firstOrFail();
    }

    private function absencesAutorisees(Professeur $professeur)
    {
        return Absence::whereHas('eleve.classe.emploisDuTemps', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id)
                ->whereColumn('emploi_du_temps.matiere_id', 'absences.matiere_id')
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
            'date_absence' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'motif' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', 'in:En attente,Justifiée,Non justifiée'],
            'observation' => ['nullable', 'string'],
        ];
    }
}
