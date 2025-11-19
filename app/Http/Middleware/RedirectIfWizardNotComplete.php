<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfWizardNotComplete
{
    
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
    // Si admin → on laisse passer directement
    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
     if ($user) {
    $eleve = $user->eleve;

    // S'il n'a pas encore de profil élève du tout
    if (!$eleve) {
        return redirect()->route('inscription.etape1');
    }

    // S'il manque des étapes dans son profil
    if (!$eleve->famille || !$eleve->sante || !$eleve->trajet || !$eleve->note) {
        return redirect()->route('inscription.etape1');
    }
}


        return $next($request);
    }
}
