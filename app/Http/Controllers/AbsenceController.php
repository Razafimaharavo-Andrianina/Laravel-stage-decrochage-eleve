<?php

namespace App\Http\Controllers;
use App\Models\Absence;
use App\Models\Eleve;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    
    // USER : voir seulement ses absences
    public function index()
    {
        $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();
        return response()->json($eleve->absence);
    }

    // ADMIN : voir tous les enregistrements
    public function all()
    {
        return response()->json(
            Absence::with('eleve')->get()
        );
    }

  public function storeuser(Request $request)
{
    $request->validate([
        
        'periode' => 'required|integer',
        'total_absences' => 'required|integer|min:0',
        'total_retards' => 'required|integer|min:0',
    ]);

    $eleve = Eleve::where('user_id', auth()->id())->firstOrFail();

    $absence = Absence::updateOrCreate(
        [
            'eleve_id' => $eleve->id,
            'periode' => $request->periode, // critère unique
        ],
        [
            'total_absences' => $request->total_absences,
            'total_retards' => $request->total_retards,
        ]
    );

    return response()->json($absence, 201);
}
public function store(Request $request)
{
    $request->validate([
        'eleve_id' => 'required|exists:eleves,id',
        'periode' => 'required|integer',
        'total_absences' => 'required|integer|min:0',
        'total_retards' => 'required|integer|min:0',
    ]);

    $absence = Absence::updateOrCreate(
        [
            'eleve_id' => $request->eleve_id,
            'periode' => $request->periode,
        ],
        [
            'total_absences' => $request->total_absences,
            'total_retards' => $request->total_retards,
        ]
    );

    return response()->json($absence, 201);
}


    // ADMIN : mettre à jour
    public function update(Request $request, $id)
{
    $request->validate([
        'eleve_id' => 'required|exists:eleves,id',
        'periode' => 'required|integer',
        'total_absences' => 'required|integer|min:0',
        'total_retards' => 'required|integer|min:0',
    ]);

    $absence = Absence::findOrFail($id);
    $absence->update($request->all());

    return response()->json($absence, 200);
}


    // ADMIN : supprimer
    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();
        return response()->json(null, 204);
    }
}
