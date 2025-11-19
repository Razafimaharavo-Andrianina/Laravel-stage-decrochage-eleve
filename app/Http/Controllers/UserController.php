<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Eleve;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => ['required', 'confirmed', Password::defaults()],
        'matricule' => 'nullable|string|max:50|unique:eleves,matricule',
    ], [
    'email.unique' => 'Cette adresse email est déjà utilisée par un autre utilisateur.',
    'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'password.confirmed' => 'Les mots de passe ne correspondent pas.',
]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user', // fixe le rôle pour chaque élève
    ]);
    // matricule fourni par l'admin ou généré automatiquement
    $matricule = $request->matricule ?: $this->generateMatricule($user->id);

    Eleve::create([
        'user_id' => $user->id,
        'matricule' => $matricule,
        // autres champs laissés vides/null
    ]);

     return redirect()->route('admin.eleves')->with('success', 'Utilisateur créé avec succès !');
}
// Génère un matricule du type E-00{id_user}
protected function generateMatricule($userId)
{
    // On formate pour avoir toujours 3 chiffres minimum
    return 'E-' . str_pad($userId, 3, '0', STR_PAD_LEFT);
}

}
