<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Professeur;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Schema;

class EspaceProfesseurController extends Controller
{
    public function index()
    {
        if (! Schema::hasColumn('professeurs', 'user_id')) {
            abort(503, 'La migration du compte professeur doit être appliquée avant d’ouvrir cet espace.');
        }

        $professeur = Professeur::with('matiere')
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $seances = $professeur->emploisDuTemps()
            ->with(['classe', 'matiere'])
            ->whereHas('classe', function ($query) {
                $query->whereColumn('classes.annee_scolaire', 'emploi_du_temps.annee_scolaire');
            })
            ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
            ->orderBy('heure_debut')
            ->get();

        $classes = $seances->pluck('classe')->filter()->unique('id')->values();
        $eleves = Eleve::with('classe')
            ->whereIn('classe_id', $classes->pluck('id'))
            ->whereHas('classe', function ($query) {
                $query->whereColumn('classes.annee_scolaire', 'eleves.annee_scolaire');
            })
            ->get();

        return view('professeur.dashboard', compact('professeur', 'classes', 'eleves', 'seances'));
    }

    public function pdf()
    {
        if (! Schema::hasColumn('professeurs', 'user_id')) {
            abort(503, 'La migration du compte professeur doit être appliquée avant d’ouvrir cet espace.');
        }

        $professeur = Professeur::where('user_id', auth()->id())->firstOrFail();
        $seances = $professeur->emploisDuTemps()
            ->with(['classe', 'matiere', 'professeur'])
            ->whereHas('classe', function ($query) {
                $query->whereColumn('classes.annee_scolaire', 'emploi_du_temps.annee_scolaire');
            })
            ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
            ->orderBy('heure_debut')
            ->get();
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return Pdf::loadView('emploi_du_temps.print', compact('seances', 'jours'))
            ->setPaper('a4', 'landscape')
            ->download('emploi-du-temps-professeur.pdf');
    }
}
