<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Eleve;
use Illuminate\Http\Request;

class AdminAbsenceController extends Controller
{
    // ✅ Retourne les absences d’un élève précis
    public function index($eleveId)
    {
        $eleve = Eleve::findOrFail($eleveId);
        $absences = $eleve->absence()->orderBy('periode', 'desc')->get();

        return response()->json([
            'eleve' => $eleve,
            'absences' => $absences
        ]);
    }

    // ✅ Toutes les absences (si besoin d’un tableau global)
    public function all()
    {
        $data = Absence::with('eleve:id,nom,prenom,etablissement')->get();
        return response()->json($data);
    }

    // ✅ Ajouter une absence
    public function store(Request $request)
    {
        $validated = $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'periode' => 'required|numeric', // accepte des années numériques
            'total_absences' => 'required|integer|min:0',
            'total_retards' => 'required|integer|min:0',
        ]);

        // S’il y a déjà une absence pour cette période => mise à jour au lieu de doublon
        $absence = Absence::updateOrCreate(
            [
                'eleve_id' => $validated['eleve_id'],
                'periode' => $validated['periode'],
            ],
            [
                'total_absences' => $validated['total_absences'],
                'total_retards' => $validated['total_retards'],
            ]
        );

        return response()->json($absence, 201);
    }

    // ✅ Mettre à jour une absence existante
    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $validated = $request->validate([
            'total_absences' => 'required|integer|min:0',
            'total_retards' => 'required|integer|min:0',
        ]);

        $absence->update($validated);
        return response()->json($absence);
    }

    // ✅ Supprimer
    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return response()->json(['message' => 'Supprimé avec succès']);
    }
}
