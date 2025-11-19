<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureWizardComplete
{
   public function handle(Request $request, Closure $next, $step)
    {
        $eleve = Auth::user()->eleve()->with(['famille','sante','trajet','note'])->first();
       // Si admin → on passe directement au dashboard
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (!$eleve) {
            return redirect()->route('inscription.etape1');
        }

        switch ($step) {
    case 'etape2':
        // élève créé → accès autorisé
        break;
    case 'etape3':
        if (!$eleve->famille) return redirect()->route('inscription.etape2');
        break;
    case 'etape4':
        if (!$eleve->famille || !$eleve->sante) return redirect()->route('inscription.etape3');
        break;
    case 'etape5':
        if (!$eleve->famille || !$eleve->sante || !$eleve->trajet) return redirect()->route('inscription.etape4');
        break;
    case 'etape6':
    if (!$eleve->famille || !$eleve->sante || !$eleve->trajet || !$eleve->note) {
        return redirect()->route('inscription.etape5');
    }
    break;

}
        return $next($request);
    }
}