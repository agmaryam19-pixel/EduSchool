<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use Barryvdh\DomPDF\Facade\Pdf;

class EspaceEleveController extends Controller
{
    public function index()
    {
        $eleve = Eleve::with([
            'classe',
            'notes.matiere',
            'absences.matiere',
        ])->where('user_id', auth()->id())->firstOrFail();

        $seances = collect();

        if ($eleve->classe_id) {
            $seances = EmploiDuTemps::with(['matiere', 'professeur'])
                ->where('classe_id', $eleve->classe_id)
                ->where('annee_scolaire', $eleve->annee_scolaire)
                ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                ->orderBy('heure_debut')
                ->get();
        }

        return view('eleve.dashboard', compact('eleve', 'seances'));
    }

    public function pdf()
    {
        $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();
        $seances = collect();

        if ($eleve->classe_id) {
            $seances = EmploiDuTemps::with(['classe', 'matiere', 'professeur'])
                ->where('classe_id', $eleve->classe_id)
                ->where('annee_scolaire', $eleve->annee_scolaire)
                ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                ->orderBy('heure_debut')
                ->get();
        }

        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return Pdf::loadView('emploi_du_temps.print', compact('seances', 'jours'))
            ->setPaper('a4', 'landscape')
            ->download('emploi-du-temps-eleve.pdf');
    }
}
