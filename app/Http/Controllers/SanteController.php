<?php

namespace App\Http\Controllers;
use App\Models\Eleve;
use App\Models\Sante;
use Illuminate\Http\Request;

class SanteController extends Controller
{
    
    // USER : voir seulement ses infos santé
    public function index()
    {
        $eleve = \App\Models\Eleve::where('user_id', auth()->id())->first();

        if (! $eleve) {
            return response()->json(null);
        }

        $sante = \App\Models\Sante::where('eleve_id', $eleve->id)->first();

        return response()->json($sante);
    }
    
    // USER : ajouter ou mettre à jour ses infos santé
public function store(Request $request)
{
    $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();

    $data = [
        'eleve_id' => $eleve->id,
        'condition' => $request->condition,
        'remarques' => $request->remarques,
    ];

    // Met à jour l'enregistrement existant ou crée un nouvel enregistrement
    $sante = Sante::updateOrCreate(
        ['eleve_id' => $eleve->id], // condition pour trouver l'enregistrement
        $data // données à créer ou mettre à jour
    );

    return response()->json($sante, 201);
}

    // ADMIN : voir toutes les infos santé
    public function all()
    {
        return response()->json(Sante::with('eleve')->get());
    }

}
