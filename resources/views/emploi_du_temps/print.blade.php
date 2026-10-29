<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Emploi du temps - EduSchool</title>
    <style>
        @page { size: landscape; margin: 12mm; }
        body { margin: 0; color: #203b50; font-family: DejaVu Sans, sans-serif; font-size: 10pt; }
        h1, h2, p { margin-top: 0; }
        header { margin-bottom: 18px; padding-bottom: 12px; border-bottom: 3px solid #d9b36c; }
        .brand { margin-bottom: 5px; color: #2e8c84; font-size: 10pt; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
        h1 { margin-bottom: 4px; color: #122f47; font-size: 25pt; }
        .subtitle { margin-bottom: 0; color: #788492; }
        .empty { padding: 24px; border: 1px solid #e7e6e1; text-align: center; }
        .day { margin-bottom: 14px; page-break-inside: avoid; }
        .day h2 { margin-bottom: 0; padding: 7px 9px; color: #122f47; background: #f6f1e7; font-size: 14pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 8px; border: 1px solid #dfe5e8; text-align: left; vertical-align: top; }
        th { color: #122f47; background: #eaf5f3; font-size: 8pt; text-transform: uppercase; }
        tr { page-break-inside: avoid; }
        .no-session { padding: 8px; border: 1px solid #dfe5e8; color: #788492; }
        .time { white-space: nowrap; font-weight: bold; }
        .year { white-space: nowrap; }
    </style>
</head>
<body>
<main>
    <header>
        <p class="brand">EduSchool</p>
        <h1>Emploi du temps</h1>
        <p class="subtitle">Planning hebdomadaire · Du lundi au samedi</p>
    </header>

    @if ($seances->isEmpty())
        <p class="empty">Aucun emploi du temps n'est disponible.</p>
    @else
        @foreach ($jours as $jour)
            @php($seancesDuJour = $seances->where('jour', $jour))
            <section class="day">
                <h2>{{ $jour }}</h2>
                @if ($seancesDuJour->isEmpty())
                    <p class="no-session">Aucune séance prévue.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Horaire</th>
                                <th>Matière</th>
                                <th>Classe</th>
                                <th>Professeur</th>
                                <th>Salle</th>
                                <th>Année scolaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($seancesDuJour as $seance)
                                <tr>
                                    <td class="time">{{ substr($seance->heure_debut, 0, 5) }} - {{ substr($seance->heure_fin, 0, 5) }}</td>
                                    <td>{{ $seance->matiere->nom ?? 'Indisponible' }}</td>
                                    <td>{{ $seance->classe->nom ?? 'Indisponible' }}</td>
                                    <td>{{ $seance->professeur->prenom ?? '' }} {{ $seance->professeur->nom ?? '' }}</td>
                                    <td>{{ $seance->salle }}</td>
                                    <td class="year">{{ $seance->annee_scolaire }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        @endforeach
    @endif
</main>
</body>
</html>
