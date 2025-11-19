<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Absence;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ElevesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    { 
        //insensible à la casse et aux accents
        $row = array_change_key_case($row, CASE_LOWER);

      // ⚙️ Vérifie que la ligne contient bien un email
        if (empty($row['email'])) {
            return null; // ignore les lignes sans email
        }

        // 🧩 Récupère la base du mail (avant le @)
        $baseEmail = explode('@', $row['email'])[0];
        $defaultPassword = $baseEmail . '1234';

        // 1️⃣ Vérifie si le user existe déjà, sinon le crée
        $user = User::where('email', $row['email'])->first();

        if (!$user) {
            $user = User::create([
                'name' => trim($row['prenom'] . ' ' . $row['nom']),
                'email' => $row['email'],
                'password' => Hash::make($defaultPassword),
                'role' => 'user',
            ]);
        }

        // 2️⃣ Vérifie si l’élève existe déjà, sinon le crée
        $eleve = Eleve::where('email', $row['email'])->first();

        if (!$eleve) {
            $eleve = Eleve::create([
                'nom' => $row['nom'],
                'prenom' => $row['prenom'],
                'adresse' => $row['adresse'],
                'etablissement' => $row['etablissement'] ?? 'Non défini',
                'date_naissance' => $row['date_naissance'],
                'email' => $row['email'],
                'user_id' => $user->id,
                'classe' => $row['classe'] ?? 'Inconnue',
                'matricule' => !empty($row['matricule'])? $row['matricule'] : 'E-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),

            ]);
        }

 // 3️⃣ Crée ou met à jour les notes
        Note::updateOrCreate(
            ['eleve_id' => $eleve->id, 'annee' => $row['annee'] ?? date('Y')],
            [
                'trimestre1' => $row['trimestre1'] ?? null,
                'trimestre2' => $row['trimestre2'] ?? null,
                'trimestre3' => $row['trimestre3'] ?? null,
                'redouble' => $row['redouble'] ?? 0,
                
            ]
        );
        /* 3️⃣ Ajoute les notes
        Note::create([
            'eleve_id' => $eleve->id,
            'trimestre1' => $row['trimestre1'] ?? null,
            'trimestre2' => $row['trimestre2'] ?? null,
            'trimestre3' => $row['trimestre3'] ?? null,
            'redouble' => $row['redouble'] ?? 0,
            'annee' => $row['annee'] ?? date('Y'),
        ]);*/

        /* 4️⃣ Ajoute les absences
        Absence::create([
            'eleve_id' => $eleve->id,
            'periode' => $row['annee'] ?? date('Y'),
            'total_absences' => $row['total_absences'] ?? 0,
            'total_retards' => $row['total_retards'] ?? 0,
        ]);*/
          // 4️⃣ Crée ou met à jour les absences
        Absence::updateOrCreate(
            ['eleve_id' => $eleve->id, 'periode' => $row['annee'] ?? date('Y')],
            [
                'total_absences' => $row['total_absences'] ?? 0,
                'total_retards' => $row['total_retards'] ?? 0,
            ]
        );


        return $eleve;
    }
}
