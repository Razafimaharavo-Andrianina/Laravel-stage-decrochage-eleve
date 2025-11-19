<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // READ (uniquement les notes de l’élève connecté)
    public function index()
    {
         $eleve = auth()->user()->eleve;
    if (!$eleve) {
        return response()->json(null);
    }

    // Récupère la première note (résumé unique par élève)
    /*$note = \App\Models\Note::where('eleve_id', $eleve->id)->first();
    return response()->json($note);*/
    // Nouveau code
$notes = \App\Models\Note::where('eleve_id', $eleve->id)
    ->orderBy('annee', 'desc')
    ->get();

return response()->json($notes);

    }

    // (Pas de CREATE/UPDATE/DELETE côté élève pour l’instant)

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Nettoyer les espaces ou caractères invisibles
    $request->merge([
        'annee' => trim((string)$request->annee)
    ]);
    $request->validate([
        'trimestre1' => 'nullable|numeric|min:0|max:20',
        'trimestre2' => 'nullable|numeric|min:0|max:20',
        'trimestre3' => 'nullable|numeric|min:0|max:20',
        'redouble' => 'required|in:0,1',
        'annee' => 'required|regex:/^20\d{2}$/'
    ]);

    $eleve = \App\Models\Eleve::where('user_id', auth()->id())->firstOrFail();

    $data = $request->all();
    $data['eleve_id'] = $eleve->id;

    // Met à jour la note si elle existe déjà pour cet élève, sinon crée une nouvelle
    $note = \App\Models\Note::updateOrCreate(
        [
        'eleve_id' => $eleve->id,
        'annee' => $request->annee// ➕ ajoute l’année comme clé unique
         ], 
        $data // données à créer ou mettre à jour
    );
    return response()->json($note, 201);
}

// ADMIN : voir toutes les notes
public function all()
{
    return response()->json(\App\Models\Note::with('eleve')->get());
}

// ADMIN : créer ou mettre à jour une note
public function storeAdmin(Request $request)
{
    $request->validate([
        'eleve_id' => 'required|exists:eleves,id',
        'annee' => 'required|regex:/^20\d{2}$/',
        'trimestre1' => 'nullable|numeric|min:0|max:20',
        'trimestre2' => 'nullable|numeric|min:0|max:20',
        'trimestre3' => 'nullable|numeric|min:0|max:20',
        'redouble' => 'nullable|in:0,1',

    ]);

    $data = $request->all();

    $note = \App\Models\Note::updateOrCreate(
        [
            'eleve_id' => $request->eleve_id,
            'annee' => $request->annee,
        ],
        $data
    );

    return response()->json($note, 201);
}

// ADMIN : mettre à jour une note
public function updateAdmin(Request $request, $id)
{
    $note = \App\Models\Note::findOrFail($id);
    $note->update($request->all());
    return response()->json($note, 200);
}

// ADMIN : supprimer une note
public function destroyAdmin($id)
{
    $note = \App\Models\Note::findOrFail($id);
    $note->delete();
    return response()->json(null, 204);
}

}
