<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use Illuminate\Http\Request;
use App\Models\User;
//pour l'import
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ElevesImport;
use App\Models\Prediction;
//envoie de mail
use Illuminate\Support\Facades\Mail;
class EleveController extends Controller
{
    // READ (uniquement les élèves du user connecté)
    public function index()
    {
        return response()->json(
            Eleve::where('user_id', auth()->id())->get()
        );
         
    }

    // CREATE ou UPDATE si l'élève existe déjà pour l'utilisateur connecté
public function store(Request $request)
{
    $data = $request->all();
    $data['user_id'] = auth()->id(); // lie à l’utilisateur connecté

    $eleve = Eleve::updateOrCreate(
        ['user_id' => auth()->id()], // condition pour trouver l'enregistrement existant
        $data // données à créer ou mettre à jour
    );

    return response()->json($eleve, 201);
}



    // Affiche les infos de l'élève connecté
    public function show($id)
    {
        $eleve = Eleve::where('user_id', auth()->id())->findOrFail($id);
        return response()->json($eleve);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $eleve = Eleve::where('user_id', auth()->id())->findOrFail($id);
        $eleve->update($request->all());

        return response()->json($eleve, 200);
    }

    // DELETE
 public function destroy($id)
{
    $eleve = Eleve::with(['sante', 'absence','note', 'trajet', 'famille', 'predictions', 'user'])->findOrFail($id);

    // Supprimer les relations manuellement
    if ($eleve->sante) {
        $eleve->sante->delete();
    }
    if ($eleve->absence) {
        $eleve->absence->each->delete();
    }
    if ($eleve->note) {
        $eleve->note->each->delete();
    }
    if ($eleve->trajet) {
        $eleve->trajet->delete();
    }
    if ($eleve->famille) {
        $eleve->famille->delete();
    }
    if ($eleve->predictions) {
        $eleve->predictions->each->delete();
    }

    // Supprimer l'élève
    $eleve->delete();

    // Supprimer l'utilisateur lié
    if ($eleve->user) {
        $eleve->user->delete();
    }

    return response()->json(['message' => 'Élève et toutes ses données liées supprimés avec succès !']);
}

    


public function all()
{
    $eleves = User::where('role', 'user')
        ->leftJoin('eleves', 'users.id', '=', 'eleves.user_id')
        ->select(
            'users.id as user_id',
            'users.email',
            'eleves.id as eleve_id',
            'eleves.matricule',
            'eleves.nom',
            'eleves.prenom',
            'eleves.classe',
            'eleves.etablissement'
        )
        ->get()
        ->map(function($item) {
            return [
                'user_id' => $item->user_id,
                'email' => $item->email,
                'eleve_id' => $item->eleve_id, // ✅ On renvoie l'id de l'élève dans le JSON
                'matricule' => $item->matricule,
                'nom' => $item->nom ?? 'Informations personnelles pas encore remplies',
                'prenom' => $item->prenom ?? '',
                'etablissement' => $item->etablissement ?? '',
                'classe' => $item->classe ?? '',
            ];
        });

    return response()->json($eleves);
}

// 🔹 Détails complets d’un élève avec toutes ses relations
    public function getDetails($id)
    {
        $eleve = Eleve::with([
            'sante',
            'absence',
            'note',
            'trajet',
            'famille'
        ])->find($id);

        if (!$eleve) {
            return response()->json(['message' => 'Élève non trouvé'], 404);
        }

        return response()->json($eleve);
    }
   

//importation eleve format csv/xlsx
    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv'
    ]);

    Excel::import(new ElevesImport, $request->file('file'));

    return back()->with('success', '✅ Importation réussie !');
}
//envoie de mail 
public function contacterEleve(Request $request)
{
    $eleveId = $request->input('eleve_id');
    $message = $request->input('message', 'Bonjour, veuillez consulter votre tableau de bord pour plus d’informations.');

    $eleve = \App\Models\Eleve::find($eleveId);

    if (!$eleve || !$eleve->email) {
        return response()->json(['error' => 'Élève ou adresse e-mail introuvable.'], 404);
    }

    // ✅ Envoi du mail
    Mail::raw($message, function ($mail) use ($eleve) {
        $mail->to($eleve->email)
             ->subject("Message de l'administration scolaire");
    });

    return response()->json(['success' => 'E-mail envoyé avec succès à ' . $eleve->prenom . ' ' . $eleve->nom]);
}
//dashboard coté élève
public function dashboard()
{
    $user = auth()->user();

    $eleve = \App\Models\Eleve::where('user_id', $user->id)
        ->with(['note', 'absence', 'sante', 'trajet', 'famille', 'predictions'])
        ->first();

    if (!$eleve) {
        return response()->json(['error' => 'Aucun élève trouvé pour cet utilisateur.'], 404);
    }

    // ✅ Moyenne générale
    $notes = $eleve->note;
    $total = 0;
    $count = 0;

    foreach ($notes as $n) {
        $valeurs = [];

        if (is_numeric($n->trimestre1)) $valeurs[] = (float)$n->trimestre1;
        if (is_numeric($n->trimestre2)) $valeurs[] = (float)$n->trimestre2;
        if (is_numeric($n->trimestre3)) $valeurs[] = (float)$n->trimestre3;

        if (count($valeurs) > 0) {
            $total += array_sum($valeurs) / count($valeurs);
            $count++;
        }
    }

    $moyenneGenerale = $count > 0 ? round($total / $count, 2) : 0;

    // ✅ Somme absences et retards
    $totalAbsences = $eleve->absence->sum('total_absences') ?? 0;
    $totalRetards = $eleve->absence->sum('total_retards') ?? 0;

    // ✅ Dernière prédiction (si existante)
    $prediction = $eleve->predictions->last();

    return response()->json([
        'matricule' => $eleve->matricule,
        'nom' => $eleve->nom,
        'prenom' => $eleve->prenom,
        'etablissement' => $eleve->etablissement,
        'moyenne_generale' => $moyenneGenerale,
        'prediction' => $prediction ? [
            'niveau' => $prediction->niveau_risque,
            'score' => $prediction->score
        ] : [
            'niveau' => 'Non évalué',
            'score' => 0
        ],
        'absences' => [
            'total_absences' => $totalAbsences,
            'total_retards' => $totalRetards,
        ],
        'famille' => $eleve->famille->situation_financiere ?? 'Non renseignée',
        'sante' => $eleve->sante->condition ?? 'Non renseignée',
        'trajet' => $eleve->trajet->duree_minutes ?? 'Non renseigné',
    ]);
}
//modification matricule
public function updateMatricule(Request $request, $id)
{
    $request->validate([
        'matricule' => 'required|string|max:50|unique:eleves,matricule,' . $id,
    ]);

    $eleve = \App\Models\Eleve::findOrFail($id);
    $eleve->matricule = $request->matricule;
    $eleve->save();

    return response()->json(['success' => true, 'message' => 'Matricule mis à jour avec succès.']);
}






}