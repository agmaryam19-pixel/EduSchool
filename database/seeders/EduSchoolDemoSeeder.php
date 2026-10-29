<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class EduSchoolDemoSeeder extends Seeder
{
    public function run()
    {
        $anneeScolaire = '2026-2027';

        $matieres = [
            ['nom' => 'Mathématiques', 'code' => 'MATH01', 'description' => 'Calcul et résolution de problèmes.', 'statut' => 'Actif'],
            ['nom' => 'Français', 'code' => 'FR01', 'description' => 'Langue française et littérature.', 'statut' => 'Actif'],
            ['nom' => 'Sciences naturelles', 'code' => 'SCI01', 'description' => 'Découverte des sciences et du vivant.', 'statut' => 'Actif'],
            ['nom' => 'Histoire-Géographie', 'code' => 'HG01', 'description' => 'Repères historiques et géographiques.', 'statut' => 'Actif'],
            ['nom' => 'Anglais', 'code' => 'ANG01', 'description' => 'Initiation à la langue anglaise.', 'statut' => 'Actif'],
        ];

        $matieresParCode = [];

        foreach ($matieres as $donnees) {
            $matiere = Matiere::firstOrCreate(
                ['code' => $donnees['code']],
                $donnees
            );

            $matieresParCode[$donnees['code']] = $matiere;
        }

        $classes = [
            ['nom' => '6ème A', 'niveau' => 'college', 'salle' => 'Salle 1'],
            ['nom' => '6ème B', 'niveau' => 'college', 'salle' => 'Salle 2'],
            ['nom' => '5ème A', 'niveau' => 'college', 'salle' => 'Salle 3'],
            ['nom' => 'CM2 A', 'niveau' => 'primaire', 'salle' => 'Salle 4'],
        ];

        $classesParNom = [];

        foreach ($classes as $donnees) {
            $classe = Classe::firstOrCreate(
                ['nom' => $donnees['nom'], 'annee_scolaire' => $anneeScolaire],
                ['niveau' => $donnees['niveau'], 'salle' => $donnees['salle']]
            );

            $classesParNom[$donnees['nom']] = $classe;
        }

        $eleves = [
            ['ELV-DEMO-001', 'Amina', 'Bennani', 'Féminin', '2014-03-12', '6ème A'],
            ['ELV-DEMO-002', 'Youssef', 'El Amrani', 'Masculin', '2014-07-21', '6ème A'],
            ['ELV-DEMO-003', 'Salma', 'Tazi', 'Féminin', '2014-01-08', '6ème A'],
            ['ELV-DEMO-004', 'Adam', 'Berrada', 'Masculin', '2014-11-02', '6ème A'],
            ['ELV-DEMO-005', 'Lina', 'Idrissi', 'Féminin', '2014-05-16', '6ème B'],
            ['ELV-DEMO-006', 'Omar', 'Alaoui', 'Masculin', '2014-09-24', '6ème B'],
            ['ELV-DEMO-007', 'Nour', 'Fassi', 'Féminin', '2014-02-19', '6ème B'],
            ['ELV-DEMO-008', 'Ilyas', 'Khalfi', 'Masculin', '2014-12-05', '6ème B'],
            ['ELV-DEMO-009', 'Maya', 'Tazi', 'Féminin', '2015-04-10', '5ème A'],
            ['ELV-DEMO-010', 'Hamza', 'El Fassi', 'Masculin', '2015-08-17', '5ème A'],
            ['ELV-DEMO-011', 'Inès', 'Bouzid', 'Féminin', '2015-06-03', '5ème A'],
            ['ELV-DEMO-012', 'Rayan', 'Amrani', 'Masculin', '2015-10-28', '5ème A'],
            ['ELV-DEMO-013', 'Aya', 'Chraibi', 'Féminin', '2016-02-14', 'CM2 A'],
            ['ELV-DEMO-014', 'Mehdi', 'Ouazzani', 'Masculin', '2016-05-30', 'CM2 A'],
            ['ELV-DEMO-015', 'Laila', 'Mansouri', 'Féminin', '2016-09-11', 'CM2 A'],
        ];

        $elevesParIdentifiant = [];

        foreach ($eleves as $donnees) {
            $eleve = Eleve::firstOrCreate(
                ['identifiant' => $donnees[0]],
                [
                    'prenom' => $donnees[1],
                    'nom' => $donnees[2],
                    'genre' => $donnees[3],
                    'date_naissance' => $donnees[4],
                    'lieu_naissance' => 'Rabat',
                    'nationalite' => 'Marocaine',
                    'photo' => null,
                    'classe_id' => $classesParNom[$donnees[5]]->id,
                    'annee_scolaire' => $anneeScolaire,
                    'date_inscription' => '2026-09-01',
                    'email' => null,
                    'telephone' => null,
                    'nom_responsable' => 'Responsable de ' . $donnees[1],
                    'lien_parente' => 'Parent',
                    'telephone_responsable' => null,
                    'statut' => 'Actif',
                ]
            );

            $elevesParIdentifiant[$donnees[0]] = $eleve;
        }

        $professeurs = [
            ['Professeur', 'Demo 01', 'prof.demo01@eduschool.test', '0600000001', 'Mathématiques', 'MATH01'],
            ['Professeur', 'Demo 02', 'prof.demo02@eduschool.test', '0600000002', 'Français', 'FR01'],
            ['Professeur', 'Demo 03', 'prof.demo03@eduschool.test', '0600000003', 'Sciences naturelles', 'SCI01'],
            ['Professeur', 'Demo 04', 'prof.demo04@eduschool.test', '0600000004', 'Histoire-Géographie', 'HG01'],
        ];

        $professeursParCodeMatiere = [];

        foreach ($professeurs as $donnees) {
            $professeur = Professeur::firstOrCreate(
                ['email' => $donnees[2]],
                [
                    'prenom' => $donnees[0],
                    'nom' => $donnees[1],
                    'telephone' => $donnees[3],
                    'specialite' => $donnees[4],
                    'statut' => 'Actif',
                    'matiere_id' => $matieresParCode[$donnees[5]]->id,
                ]
            );

            $professeursParCodeMatiere[$donnees[5]] = $professeur;
        }

        $notes = [
            ['ELV-DEMO-001', 'MATH01', 14.50, 1.00, 'Contrôle de démonstration 1', '2026-09-15'],
            ['ELV-DEMO-002', 'FR01', 16.00, 1.00, 'Contrôle de démonstration 2', '2026-09-16'],
            ['ELV-DEMO-005', 'MATH01', 12.75, 2.00, 'Devoir de démonstration 1', '2026-09-17'],
            ['ELV-DEMO-009', 'SCI01', 18.00, 1.50, 'Devoir de démonstration 2', '2026-09-18'],
            ['ELV-DEMO-013', 'HG01', 15.25, 1.00, 'Contrôle de démonstration 3', '2026-09-19'],
        ];

        foreach ($notes as $donnees) {
            $eleveId = $elevesParIdentifiant[$donnees[0]]->id;
            $matiereId = $matieresParCode[$donnees[1]]->id;

            Note::firstOrCreate(
                [
                    'eleve_id' => $eleveId,
                    'matiere_id' => $matiereId,
                    'type_evaluation' => $donnees[4],
                    'date_evaluation' => $donnees[5],
                ],
                [
                    'note' => $donnees[2],
                    'coefficient' => $donnees[3],
                    'observation' => 'Donnée de démonstration EduSchool.',
                ]
            );
        }

        $absences = [
            ['ELV-DEMO-003', 'MATH01', '2026-09-21', '08:00:00', '09:00:00', 'En attente'],
            ['ELV-DEMO-006', 'FR01', '2026-09-22', '09:00:00', '10:00:00', 'Justifiée'],
            ['ELV-DEMO-010', 'SCI01', '2026-09-23', '10:00:00', '11:00:00', 'Non justifiée'],
            ['ELV-DEMO-014', 'HG01', '2026-09-24', '11:00:00', '12:00:00', 'En attente'],
        ];

        foreach ($absences as $donnees) {
            $eleveId = $elevesParIdentifiant[$donnees[0]]->id;
            $matiereId = $matieresParCode[$donnees[1]]->id;
            $motifDemo = 'Absence de démonstration EduSchool';

            Absence::firstOrCreate(
                [
                    'eleve_id' => $eleveId,
                    'matiere_id' => $matiereId,
                    'date_absence' => $donnees[2],
                    'heure_debut' => $donnees[3],
                    'motif' => $motifDemo,
                ],
                [
                    'heure_fin' => $donnees[4],
                    'statut' => $donnees[5],
                    'observation' => 'Donnée de démonstration EduSchool.',
                ]
            );
        }

        $seances = [
            ['6ème A', 'MATH01', 'Lundi', '08:00:00', '09:00:00'],
            ['6ème A', 'FR01', 'Lundi', '09:00:00', '10:00:00'],
            ['6ème A', 'SCI01', 'Mercredi', '08:00:00', '09:00:00'],
            ['6ème B', 'HG01', 'Mardi', '08:00:00', '09:00:00'],
            ['6ème B', 'MATH01', 'Jeudi', '09:00:00', '10:00:00'],
            ['CM2 A', 'FR01', 'Vendredi', '10:00:00', '11:00:00'],
        ];

        foreach ($seances as $donnees) {
            $classe = $classesParNom[$donnees[0]];
            $matiere = $matieresParCode[$donnees[1]];
            $professeur = $professeursParCodeMatiere[$donnees[1]];

            EmploiDuTemps::firstOrCreate(
                [
                    'classe_id' => $classe->id,
                    'matiere_id' => $matiere->id,
                    'professeur_id' => $professeur->id,
                    'jour' => $donnees[2],
                    'heure_debut' => $donnees[3],
                    'annee_scolaire' => $anneeScolaire,
                ],
                [
                    'heure_fin' => $donnees[4],
                    'salle' => $classe->salle,
                ]
            );
        }
    }
}
