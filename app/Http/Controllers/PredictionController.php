<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Prediction;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        $eleves = Eleve::with(['note', 'absence', 'sante', 'trajet', 'famille'])->get();

        // Poids max (en %)
        $WEIGHTS = [
            'notes'   => 30,
            'absences'=> 20,
            'sante'   => 15,
            'famille' => 20,
            'trajet'  => 15,
        ];

        return response()->json($eleves->map(function ($eleve) use ($WEIGHTS) {

            $reasons = [];

            /* ================================================================
               1) NOTES — score interne MAX = 6
            ================================================================= */
            $notes_raw = 0;
            $notes_max = 6;

            $notes = $eleve->note;
            $moyenne = null;

            if ($notes->isNotEmpty()) {
                $allVals = [];

                foreach ($notes as $note) {
                    $vals = array_filter([$note->trimestre1, $note->trimestre2, $note->trimestre3], fn($v) => $v !== null && $v !== '');
                    $allVals = array_merge($allVals, $vals);
                }

                if (count($allVals) > 0) {
                    $moyenne = array_sum($allVals) / count($allVals);

                    if ($moyenne < 10) {
                        $notes_raw += 4;
                        $reasons[] = "Moyenne faible (".number_format($moyenne,2).")";
                    } elseif ($moyenne < 12) {
                        $notes_raw += 2;
                        $reasons[] = "Moyenne basse (".number_format($moyenne,2).")";
                    } elseif ($moyenne > 12) {
                        $notes_raw -= 1; // ton code
                    }
                }

                // Redoublement
                $nbR = $notes->where('redouble',1)->count();
                if ($nbR > 0) {
                    $notes_raw += 2;
                    $reasons[] = "A déja redoubler";
                }
            }

            // Normalisation
            $notes_percent = max(0, min(1, $notes_raw / $notes_max)) * $WEIGHTS['notes'];


            /* ================================================================
               2) ABSENCES — score interne MAX = 6
            ================================================================= */
            $abs_raw = 0;
            $abs_max = 6;

            $absences = $eleve->absence;

            if ($absences->isNotEmpty()) {
                $totalAbs = $absences->sum('total_absences');
                $totalRet = $absences->sum('total_retards');

                if ($totalAbs > 15) {
                    $abs_raw += 4;
                    $reasons[] = "Absences élevées ({$totalAbs} jrs)";
                } elseif ($totalAbs > 7) {
                    $abs_raw += 2;
                    $reasons[] = "Absences modérées ({$totalAbs} jrs)";
                }

                if ($totalRet > 140) {
                    $abs_raw += 2;
                    $reasons[] = "Retards importants ({$totalRet} mn)";
                } elseif ($totalRet > 60) {
                    $abs_raw += 1;
                    $reasons[] = "Retards fréquents ({$totalRet} mn)";
                }
            }

            $abs_percent = max(0, min(1, $abs_raw / $abs_max)) * $WEIGHTS['absences'];


            /* ================================================================
               3) SANTÉ — score interne MAX = 6
            ================================================================= */
            $sante_raw = 0;
            $sante_max = 6;

            $sante = $eleve->sante;

            if ($sante) {
                switch ($sante->condition) {
                    case 'Bonne santé': break;
                    case 'Fatigue fréquente':
                    case 'Stress fréquente':
                        $sante_raw += 1;
                        $reasons[] = "Stress ou fatigue";
                        break;
                    case 'Santé fragile':
                        $sante_raw += 2;
                        $reasons[] = "Santé fragile";
                        break;
                    case 'Maladie chronique':
                        $sante_raw += 3;
                        $reasons[] = "Maladie chronique";
                        break;
                }
            }

            $sante_percent = max(0, min(1, $sante_raw / $sante_max)) * $WEIGHTS['sante'];


            /* ================================================================
               4) FAMILLE — score interne MAX = 6
            ================================================================= */
            $fam_raw = 0;
            $fam_max = 6;

            $fam = $eleve->famille;

            if ($fam) {

                // Profession parents
                switch ($fam->profession_parents) {
                    case 'Profession Commerciale':
                        $fam_raw += 1; $reasons[] = "Parents commerçants"; break;
                    case 'Profession Agricole':
                        $fam_raw += 2; $reasons[] = "Parents agriculteurs"; break;
                    case 'Autre':
                        $fam_raw += 1; $reasons[] = "Profession instable des parents"; break;
                }

                // Nombre enfants
                $nb = (int) $fam->nombre_enfants;
                if ($nb >= 5) { $fam_raw += 3; $reasons[] = "Famille très nombreuse"; }
                elseif ($nb == 4) { $fam_raw += 2; $reasons[] = "Famille nombreuse"; }
                elseif ($nb == 3) { $fam_raw += 1; $reasons[] = "Famille de 3 enfants"; }

                // Situation financière
                switch ($fam->situation_financiere) {
                    case 'Aisé':
                        $fam_raw -= 1;
                        break;
                    case 'Classe moyenne':
                        $fam_raw += 1; $reasons[] = "Classe moyenne"; break;
                    case 'En difficulté':
                        $fam_raw += 3; $reasons[] = "Situation financière difficile"; break;
                }
            }

            $fam_percent = max(0, min(1, $fam_raw / $fam_max)) * $WEIGHTS['famille'];


            /* ================================================================
               5) TRAJET — score interne MAX = 6
            ================================================================= */
            $traj_raw = 0;
            $traj_max = 6;

            $traj = $eleve->trajet;

            if ($traj) {

                $duree = (int) $traj->duree_minutes;

                if ($duree >= 60) { $traj_raw += 3; $reasons[] = "Trajet très long ({$duree} min)"; }
                elseif ($duree >= 30) { $traj_raw += 2; $reasons[] = "Trajet long ({$duree} min)"; }
                elseif ($duree >= 15) { $traj_raw += 1; }

                switch ($traj->moyen_transport) {
                    case 'À pied': $traj_raw += 2; $reasons[]="Transport :À pied"; break;
                    case 'Voiture': $traj_raw -= 1; break;
                    case 'Vélo': $traj_raw += 1; break;
                    case 'Bus': $traj_raw += 2; $reasons[]="Transport :Bus"; break;
                    case 'Autre': $traj_raw += 1; break;
                }
            }

            $traj_percent = max(0, min(1, $traj_raw / $traj_max)) * $WEIGHTS['trajet'];


            /* ================================================================
               SCORE FINAL
            ================================================================= */
            $final_percent = round(
                $notes_percent +
                $abs_percent +
                $sante_percent +
                $fam_percent +
                $traj_percent
            );

            // Niveau
            if ($final_percent >= 66) $niveau = "Élevé";
            elseif ($final_percent >= 33) $niveau = "Moyen";
            else $niveau = "Faible";

            // Commentaire global
            $commentaire = count($reasons)
                ? implode(" — ", $reasons)
                : "Aucun facteur de risque majeur";

            // Sauvegarde
            Prediction::updateOrCreate(
                ['eleve_id' => $eleve->id],
                [
                    'score' => $final_percent,
                    'niveau_risque' => $niveau,
                    'model_version' => 'v2.0',
                    'computed_at' => now(),
                ]
            );

            return [
                'id' => $eleve->id,
                'nom' => $eleve->nom,
                'prenom' => $eleve->prenom,
                'matricule'=> $eleve->matricule,
                'classe'=> $eleve->classe,
                'score_percent' => $final_percent,
                'niveau_risque' => $niveau,
                'commentaire' => $commentaire,
            ];
        }));
    }
}
