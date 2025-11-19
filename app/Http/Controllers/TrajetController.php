<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Eleve;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eleve = \App\Models\Eleve::where('user_id', auth()->id())->first();

        if (! $eleve) {
            return response()->json(null);
        }

        $trajet = \App\Models\Trajet::where('eleve_id', $eleve->id)->first();

        return response()->json($trajet);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'duree_minutes' => 'required|integer|min:1',
        'moyen_transport' => 'nullable|string|max:255',
    ]);

    $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();

    $data = $request->all();
    $data['eleve_id'] = $eleve->id;

    // Met à jour le trajet si il existe déjà pour cet élève, sinon crée un nouvel enregistrement
    $trajet = Trajet::updateOrCreate(
        ['eleve_id' => $eleve->id], // condition pour trouver l'enregistrement
        $data // données à créer ou mettre à jour
    );

    return response()->json($trajet, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(Trajet $trajet)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trajet $trajet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trajet $trajet)
    {
        // Vérifier que le trajet appartient à l'utilisateur
        $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();

        if ($trajet->eleve_id !== $eleve->id) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $request->validate([
            'duree_minutes' => 'required|integer|min:1',
            'moyen_transport' => 'nullable|string|max:255',
        ]);

        $trajet->update($request->only(['duree_minutes','moyen_transport']));

        return response()->json($trajet);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trajet $trajet)
    {
        //
    }
}
