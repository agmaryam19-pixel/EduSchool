<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Professeur;
use App\Notifications\EduSchoolNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EmploiDuTempsController extends Controller
{
    private $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    public function index()
    {
        $seances = EmploiDuTemps::with(['classe', 'matiere', 'professeur'])
            ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
            ->orderBy('heure_debut')
            ->get();
        $jours = $this->jours;

        return view('admin.emploi_du_temps.index', compact('seances', 'jours'));
    }

    public function pdf()
    {
        $seances = EmploiDuTemps::with(['classe', 'matiere', 'professeur'])
            ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
            ->orderBy('heure_debut')
            ->get();
        $jours = $this->jours;

        return Pdf::loadView('emploi_du_temps.print', compact('seances', 'jours'))
            ->setPaper('a4', 'landscape')
            ->download('emploi-du-temps.pdf');
    }

    public function create()
    {
        $classes = Classe::orderBy('nom')->get();
        $matieres = Matiere::orderBy('nom')->get();
        $professeurs = Professeur::orderBy('nom')->orderBy('prenom')->get();
        $jours = $this->jours;

        return view('admin.emploi_du_temps.create', compact('classes', 'matieres', 'professeurs', 'jours'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles(), $this->messages());

        if ($this->aUnConflit($donnees)) {
            return back()->withInput()->withErrors([
                'heure_debut' => 'Cette séance chevauche déjà une séance pour cette classe ou ce professeur, le même jour et la même année scolaire.',
            ]);
        }

        $seance = EmploiDuTemps::create($donnees);
        $seance->load(['classe', 'matiere']);

        $message = 'Une séance de ' . ($seance->matiere->nom ?? 'matière')
            . ' est prévue pour ' . ($seance->classe->nom ?? 'votre classe')
            . ' le ' . $seance->jour . ' de '
            . substr($seance->heure_debut, 0, 5) . ' à ' . substr($seance->heure_fin, 0, 5) . '.';

        $this->notifierUtilisateurs([$seance->toArray()], 'Nouvelle séance', $message);

        return redirect()->route('admin.emploi-du-temps.index')->with('success', 'La séance a été ajoutée avec succès.');
    }

    public function show($id)
    {
        $seance = EmploiDuTemps::with(['classe', 'matiere', 'professeur'])->findOrFail($id);

        return view('admin.emploi_du_temps.show', compact('seance'));
    }

    public function edit($id)
    {
        $seance = EmploiDuTemps::findOrFail($id);
        $classes = Classe::orderBy('nom')->get();
        $matieres = Matiere::orderBy('nom')->get();
        $professeurs = Professeur::orderBy('nom')->orderBy('prenom')->get();
        $jours = $this->jours;

        return view('admin.emploi_du_temps.create', compact('seance', 'classes', 'matieres', 'professeurs', 'jours'));
    }

    public function update(Request $request, $id)
    {
        $seance = EmploiDuTemps::findOrFail($id);
        $donnees = $request->validate($this->regles(), $this->messages());

        if ($this->aUnConflit($donnees, $seance->id)) {
            return back()->withInput()->withErrors([
                'heure_debut' => 'Cette séance chevauche déjà une séance pour cette classe ou ce professeur, le même jour et la même année scolaire.',
            ]);
        }

        $ancienneSeance = $seance->only([
            'classe_id', 'matiere_id', 'professeur_id', 'annee_scolaire',
        ]);
        $seance->update($donnees);

        if ($seance->wasChanged(['classe_id', 'matiere_id', 'professeur_id', 'annee_scolaire', 'jour', 'heure_debut', 'heure_fin', 'salle'])) {
            $this->notifierUtilisateurs(
                [$ancienneSeance, $seance->only(['classe_id', 'matiere_id', 'professeur_id', 'annee_scolaire'])],
                'Emploi du temps modifié',
                'Une séance qui vous concerne a été modifiée. Consultez votre espace pour voir le planning actualisé.'
            );
        }

        return redirect()->route('admin.emploi-du-temps.index')->with('success', 'La séance a été modifiée avec succès.');
    }

    public function destroy($id)
    {
        $seance = EmploiDuTemps::findOrFail($id);
        $seance->delete();

        return redirect()->route('admin.emploi-du-temps.index')->with('success', 'La séance a été supprimée avec succès.');
    }

    private function regles()
    {
        return [
            'classe_id' => ['required', 'exists:classes,id'],
            'matiere_id' => ['required', 'exists:matieres,id'],
            'professeur_id' => ['required', 'exists:professeurs,id'],
            'jour' => ['required', 'in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'salle' => ['required', 'string', 'max:255'],
            'annee_scolaire' => ['required', 'string', 'max:255'],
        ];
    }

    private function messages()
    {
        return [
            'classe_id.required' => 'Veuillez sélectionner une classe.',
            'classe_id.exists' => 'La classe sélectionnée n’existe pas.',
            'matiere_id.required' => 'Veuillez sélectionner une matière.',
            'matiere_id.exists' => 'La matière sélectionnée n’existe pas.',
            'professeur_id.required' => 'Veuillez sélectionner un professeur.',
            'professeur_id.exists' => 'Le professeur sélectionné n’existe pas.',
            'jour.required' => 'Veuillez sélectionner un jour.',
            'jour.in' => 'Le jour sélectionné n’est pas valide.',
            'heure_debut.required' => 'Veuillez indiquer l’heure de début.',
            'heure_debut.date_format' => 'L’heure de début doit être au format heure et minutes.',
            'heure_fin.required' => 'Veuillez indiquer l’heure de fin.',
            'heure_fin.date_format' => 'L’heure de fin doit être au format heure et minutes.',
            'heure_fin.after' => 'L’heure de fin doit être après l’heure de début.',
            'salle.required' => 'Veuillez indiquer une salle.',
            'salle.max' => 'Le nom de la salle ne peut pas dépasser 255 caractères.',
            'annee_scolaire.required' => 'Veuillez indiquer l’année scolaire.',
            'annee_scolaire.max' => 'L’année scolaire ne peut pas dépasser 255 caractères.',
        ];
    }

    private function aUnConflit(array $donnees, $seanceId = null)
    {
        $requete = EmploiDuTemps::where('jour', $donnees['jour'])
            ->where('annee_scolaire', $donnees['annee_scolaire'])
            ->where('heure_debut', '<', $donnees['heure_fin'])
            ->where('heure_fin', '>', $donnees['heure_debut'])
            ->where(function ($requete) use ($donnees) {
                $requete->where('classe_id', $donnees['classe_id'])
                    ->orWhere('professeur_id', $donnees['professeur_id']);
            });

        if ($seanceId) {
            $requete->where('id', '!=', $seanceId);
        }

        return $requete->exists();
    }

    private function notifierUtilisateurs(array $seances, $titre, $message)
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $destinataires = collect();

        foreach ($seances as $seance) {
            if (Schema::hasColumn('professeurs', 'user_id')) {
                $professeur = Professeur::with('user')->find($seance['professeur_id']);

                if ($professeur && $professeur->user && $professeur->user->role === 'professeur') {
                    $destinataires->push($professeur->user);
                }
            }

            if (Schema::hasColumn('eleves', 'user_id')) {
                $eleves = Eleve::with('user')
                    ->where('classe_id', $seance['classe_id'])
                    ->where('annee_scolaire', $seance['annee_scolaire'])
                    ->whereNotNull('user_id')
                    ->get();

                foreach ($eleves as $eleve) {
                    if ($eleve->user && $eleve->user->role === 'eleve') {
                        $destinataires->push($eleve->user);
                    }
                }
            }
        }

        foreach ($destinataires->unique('id') as $destinataire) {
            $url = $destinataire->role === 'eleve'
                ? route('eleve.espace')
                : route('professeur.espace');

            $destinataire->notify(new EduSchoolNotification($titre, $message, $url));
        }
    }
}
