<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Professeur;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function search(Request $request)
    {
        $donnees = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ], [
            'q.max' => 'La recherche ne peut pas depasser 100 caracteres.',
        ]);

        $recherche = preg_replace('/\s+/', ' ', trim((string) ($donnees['q'] ?? '')));
        $eleves = collect();
        $professeurs = collect();
        $classes = collect();
        $matieres = collect();

        if ($recherche !== '') {
            $motif = '%' . $recherche . '%';

            $eleves = Eleve::where(function ($query) use ($motif) {
                $query->where('nom', 'like', $motif)
                    ->orWhere('prenom', 'like', $motif)
                    ->orWhere('identifiant', 'like', $motif);
            })
                ->orderBy('nom')
                ->orderBy('prenom')
                ->limit(10)
                ->get();

            $professeurs = Professeur::where(function ($query) use ($motif) {
                $query->where('nom', 'like', $motif)
                    ->orWhere('prenom', 'like', $motif);
            })
                ->orderBy('nom')
                ->orderBy('prenom')
                ->limit(10)
                ->get();

            $classes = Classe::where(function ($query) use ($motif) {
                $query->where('nom', 'like', $motif)
                    ->orWhere('niveau', 'like', $motif)
                    ->orWhere('salle', 'like', $motif)
                    ->orWhere('annee_scolaire', 'like', $motif);
            })
                ->orderBy('nom')
                ->limit(10)
                ->get();

            $matieres = Matiere::where(function ($query) use ($motif) {
                $query->where('nom', 'like', $motif)
                    ->orWhere('code', 'like', $motif)
                    ->orWhere('description', 'like', $motif)
                    ->orWhere('statut', 'like', $motif);
            })
                ->orderBy('nom')
                ->limit(10)
                ->get();
        }

        $nombreResultats = $eleves->count() + $professeurs->count() + $classes->count() + $matieres->count();
        $resultats = compact('recherche', 'eleves', 'professeurs', 'classes', 'matieres', 'nombreResultats');

        if ($request->ajax()) {
            return view('admin.partials.search-results', $resultats);
        }

        return view('admin.search', $resultats);
    }

    public function index()
{
    $nombreEleves = Eleve::count();
    $nombreProfesseurs = Professeur::count();
    $nombreClasses = Classe::count();
    $nombreMatieres = Matiere::count();
    $nombreNotes = Note::count();
    $nombreAbsences = Absence::count();
    $nombreSeances = EmploiDuTemps::count();

    $messagesNonLus = \App\Models\ContactMessage::whereNull('read_at')->count();

    $absencesDuJour = Absence::with(['eleve', 'matiere'])
        ->whereDate('date_absence', today())
        ->orderBy('heure_debut')
        ->take(5)
        ->get();

    $dernieresNotes = Note::with(['eleve', 'matiere'])
        ->latest()
        ->take(5)
        ->get();

    $jours = [
        1 => 'Lundi',
        2 => 'Mardi',
        3 => 'Mercredi',
        4 => 'Jeudi',
        5 => 'Vendredi',
        6 => 'Samedi',
        7 => 'Dimanche',
    ];

    $jourActuel = $jours[now()->dayOfWeekIso];
    $seancesDuJour = collect();

    if ($jourActuel !== 'Dimanche') {
        $seancesDuJour = EmploiDuTemps::with([
            'classe',
            'matiere',
            'professeur'
        ])
            ->where('jour', $jourActuel)
            ->orderBy('heure_debut')
            ->take(5)
            ->get();
    }

    return view('admin.dashboard', compact(
        'nombreEleves',
        'nombreProfesseurs',
        'nombreClasses',
        'nombreMatieres',
        'nombreNotes',
        'nombreAbsences',
        'nombreSeances',
        'absencesDuJour',
        'dernieresNotes',
        'seancesDuJour',
        'jourActuel',
        'messagesNonLus'
    ));
}
}    
   
