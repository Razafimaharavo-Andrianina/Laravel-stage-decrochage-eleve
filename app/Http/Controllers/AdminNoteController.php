<?php

namespace App\Http\Controllers;
use App\Models\Note;
use App\Models\Eleve;
use Illuminate\Http\Request;

class AdminNoteController extends Controller
{
   // GET notes d’un élève
    public function index($eleveId)
    {
        $eleve = Eleve::findOrFail($eleveId);
        $notes = Note::where('eleve_id', $eleveId)->get();

        return response()->json([
            'eleve' => $eleve,
            'notes' => $notes
        ]);
    }

// CREATE ou UPDATE si année existe déjà
public function store(Request $request, Eleve $eleve)
{
    $validated = $request->validate([
        'annee' => 'required|numeric',
        'trimestre1' => 'nullable|numeric|min:0|max:20',
        'trimestre2' => 'nullable|numeric|min:0|max:20',
        'trimestre3' => 'nullable|numeric|min:0|max:20',
        'redouble' => 'required|integer|in:0,1',
    ]);

    // recherche si une note existe déjà pour cette année
    $note = $eleve->note()->where('annee', $validated['annee'])->first();

    if ($note) {
        $note->update($validated);
    } else {
        $note = $eleve->note()->create($validated);
    }

    return response()->json($note);
}


    // UPDATE
    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);

        $data = $request->validate([
            'annee' => 'required|integer',
            'trimestre1' => 'nullable|numeric|min:0|max:20',
            'trimestre2' => 'nullable|numeric|min:0|max:20',
            'trimestre3' => 'nullable|numeric|min:0|max:20',
            'redouble' => 'required|integer|in:0,1', 
        ]);

        $note->update($data);

        return response()->json($note, 200);
    }

    // DELETE
    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return response()->json(null, 204);
    }
    //Au lieu de récupérer l’ID depuis l’URL, passe l’élève depuis Inertia 
    public function show($id)
{
    $eleve = Eleve::findOrFail($id);
    return Inertia::render('Eleves/ProfilEleve', [
        'eleve' => $eleve
    ]);
}
}