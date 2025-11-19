<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Prediction;
use App\Models\Absence;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboardStats()
    {
        // Stats globales
        $usersCount = User::count();
        $elevesCount = Eleve::count();
        $redoubleCount = Note::where('redouble', 1)->count();

        // Stats niveau de risque
        $risqueEleveCount = Prediction::where('niveau_risque', 'Élevé')->count();
        $risqueMoyenCount = Prediction::where('niveau_risque', 'Moyen')->count();
        $risqueFaibleCount = Prediction::where('niveau_risque', 'Faible')->count();

        // Dernières prédictions (5 dernières)
        $recentPredictions = Prediction::with('eleve')
            ->orderByDesc('computed_at')
            ->take(5)
            ->get()
            ->map(function($p){
                return [
                    'id' => $p->id,
                    'nom' => $p->eleve->nom ?? '',
                    'prenom' => $p->eleve->prenom ?? '',
                    'score_percent' => $p->score,
                    'niveau_risque' => $p->niveau_risque,
                    'commentaire' => $p->commentaire ?? '',
                ];
            });

        return response()->json([
            'stats' => [
                'usersCount' => $usersCount,
                'elevesCount' => $elevesCount,
                'redoubleCount' => $redoubleCount,
                'risqueEleveCount' => $risqueEleveCount,
                'risqueMoyenCount' => $risqueMoyenCount,
                'risqueFaibleCount' => $risqueFaibleCount,
            ],
            'recentPredictions' => $recentPredictions,
        ]);
    }
     public function stats()
    {
        $totalEleves = Eleve::count();

        $nouveauxEleves = Eleve::whereMonth('created_at', Carbon::now()->month)
                               ->whereYear('created_at', Carbon::now()->year)
                               ->count();

        $totalAbsences = Absence::sum('total_absences');
        $totalRetards = Absence::sum('total_retards');

        // Engagement = 100 - (absences moyennes * 2)
        $engagement = $totalEleves > 0
            ? max(0, 100 - (($totalAbsences / max(1, $totalEleves)) * 2))
            : 100;

        // Calcul du taux de réussite
        $notes = Note::all();
        $tauxReussite = $notes->count() > 0
            ? round($notes->avg(fn($n) => ($n->trimestre1 + $n->trimestre2 + $n->trimestre3) / 3) / 20 * 100, 1)
            : 0;

        // Risques
        $risqueEleve = Prediction::where('niveau_risque', 'élevé')->count();
        $risqueMoyen = Prediction::where('niveau_risque', 'moyen')->count();
        $risqueFaible = Prediction::where('niveau_risque', 'faible')->count();

        return response()->json([
            'stats' => [
                'elevesCount' => $totalEleves,
                'nouveauxEleves' => $nouveauxEleves,
                'totalAbsences' => $totalAbsences,
                'totalRetards' => $totalRetards,
                'engagement' => round($engagement, 1),
                'tauxReussite' => $tauxReussite,
                'risqueEleveCount' => $risqueEleve,
                'risqueMoyenCount' => $risqueMoyen,
                'risqueFaibleCount' => $risqueFaible,
            ],
        ]);
    }
}
