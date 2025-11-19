<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
//redirection par defaut vers welcome
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});
//redirection vers login
/*Route::get('/', function () {
    return redirect()->route('login'); // redirige vers la route nommée 'login'
});*/

//admin cree compte(user) pour les eleves
use App\Http\Controllers\UserController;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/Ajout-Eleve', function () {
        return Inertia::render('CreateUser'); 
    })->name('ajout-eleve');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
});
//routes par defaut vers le dashboard
/*Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');    
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/etudiants', function () {
        return Inertia::render('Etudiant');
    })->name('etudiants');
});
use App\Http\Controllers\EleveController;

// Page Inertia
Route::middleware(['auth'])->group(function () {
    Route::get('/eleves', function () {
        return Inertia::render('Eleve');
    })->name('eleves');
});

// Routes CRUD JSON
Route::middleware(['auth'])->group(function () {
    Route::resource('eleves-data', EleveController::class);
});

//routes pour les notes 
use App\Http\Controllers\NoteController;

Route::middleware(['auth'])->group(function () {
    Route::get('/notes', function () {
        return Inertia::render('Note'); // Page Vue.js
    })->name('notes');

    Route::get('/notes-data', [NoteController::class, 'index']);
});
//routes pour les note entre par l'admin
use App\Http\Controllers\AdminNoteController;

// Page Vue Admin notes information de l'eleves
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin/notes', function () {
        return Inertia::render('NoteAdmin');
    })->name('admin.notes');
//pages vue admin notes de tous  les eleves
// routes/web.php
Route::middleware(['auth', 'admin'])->group(function () {
   Route::get('/admin/g-notes', fn() => Inertia::render('GAdminNote'))->name('admin.g-notes');
    Route::get('/admin/notes-data', [NoteController::class, 'all']);
    Route::post('/admin/notes-data', [NoteController::class, 'storeAdmin']);
    Route::put('/admin/notes-data/{id}', [NoteController::class, 'updateAdmin']);
    Route::delete('/admin/notes-data/{id}', [NoteController::class, 'destroyAdmin']);
   

});

    // API CRUD Notes Admin
    Route::get('/admin/eleves/{eleve}/notes', [AdminNoteController::class, 'index']);
    Route::post('/admin/eleves/{eleve}/notes', [AdminNoteController::class, 'store']);
    Route::put('/admin/notes/{note}', [AdminNoteController::class, 'update']);
    Route::delete('/admin/notes/{note}', [AdminNoteController::class, 'destroy']);
});

//routes pour la sante
use App\Http\Controllers\SanteController;

// User
Route::middleware(['auth'])->group(function () {
    Route::get('/santes', function () {
        return Inertia::render('Sante'); // Page Vue.js pour l’élève
    })->name('santes');

    Route::resource('santes-data', SanteController::class)->only(['index','store']);
});

// Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/santes', function () {
        return Inertia::render('SanteAdmin'); // Page Vue.js Admin
    })->name('admin.santes');

    Route::get('/admin/santes-data', [SanteController::class, 'all']);
});

//routes pour les absence 
use App\Http\Controllers\AbsenceController;

// Utilisateur connecté (lecture seule)
Route::middleware(['auth'])->group(function () {
    Route::get('/absences', function () {
        return Inertia::render('Absence'); // Vue côté user
    })->name('absences');

    Route::get('/absences-data', [AbsenceController::class, 'index']);
});
// ✅ Ajout : route pour que l'utilisateur enregistre ses absences
Route::middleware(['auth'])->group(function () {
    Route::post('/absences-data-user', [AbsenceController::class, 'storeuser'])->name('absences.storeuser');
    // Supprimer une absence (côté utilisateur)
    Route::middleware(['auth'])->delete('/absences-data/{id}', [AbsenceController::class, 'destroy']);

});

// Admin (CRUD complet mbola ho amboarina fa misy tsy mety)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/g-absences', function () {
        return Inertia::render('GAdminAbsence'); // Vue côté admin
    })->name('admin.g-absences');

    Route::get('/admin/absences-data', [AbsenceController::class, 'all']);
    Route::post('/admin/absences-data', [AbsenceController::class, 'store']);
    Route::put('/admin/absences-data/{id}', [AbsenceController::class, 'update']);
    Route::delete('/admin/absences-data/{id}', [AbsenceController::class, 'destroy']);
});
use App\Http\Controllers\AdminAbsenceController;
// ✅ Routes Admin (CRUD complet)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/absences', fn() => Inertia::render('AbsenceAdmin'))->name('admin.absences');

    // API pour le CRUD
    Route::get('/admin/eleves/{eleve}/absences', [AdminAbsenceController::class, 'index']);
    Route::get('/admin/absences-data', [AdminAbsenceController::class, 'all']);
    Route::post('/admin/absences-data', [AdminAbsenceController::class, 'store']);
    Route::put('/admin/absences-data/{id}', [AdminAbsenceController::class, 'update']);
    Route::delete('/admin/absences-data/{id}', [AdminAbsenceController::class, 'destroy']);
});
//routes pour recuperer toutes les eleves pour l'admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/eleves-data', [EleveController::class, 'all']); // ✅ tous les élèves
});

//separer login admin et user
Route::middleware(['auth', 'verified', 'wizard.complete.redirect'])->group(function () {
    Route::get('/dashboard', function () {
        return inertia('Dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return inertia('DashboardAdmin');
    })->name('admin.dashboard');
});


//etapes pour la creation de chaque utilisateur

// ✅ Page Inertia pour le wizard Étape 1
Route::middleware(['auth'])->group(function () {
    Route::get('/inscription/etape-1', function () {
        return Inertia::render('Wizard/Etape1Eleve');
    })->name('inscription.etape1');

    // ✅ API pour enregistrement des infos élève
    Route::post('/inscription/etape-1', [EleveController::class, 'store']);
});

use App\Http\Controllers\FamilleController;

// Étape 2 du wizard
Route::middleware(['auth','wizard.step:etape2'])->group(function () {
    Route::get('/inscription/etape-2', function () {
        return Inertia::render('Wizard/Etape2Famille');
    })->name('inscription.etape2');

    Route::post('/inscription/etape-2', [FamilleController::class, 'store']);
});

// Routes pour la page "Famille" (lecture et mise à jour)
Route::middleware(['auth'])->group(function () {
    Route::get('/famille', [FamilleController::class, 'show']);   // lire les infos de la famille de l’utilisateur
    Route::put('/famille', [FamilleController::class, 'update']); // mettre à jour les infos existantes
    
    Route::get('/familles', function () {
        return Inertia::render('Famille'); // page Vue.js
    })->name('familles');
});


// Étape 3 du wizard
Route::middleware(['auth','wizard.step:etape3'])->group(function () {
    Route::get('/inscription/etape-3', function () {
        return Inertia::render('Wizard/Etape3Sante');
    })->name('inscription.etape3');

    Route::post('/inscription/etape-3', [SanteController::class, 'store']);
});
use App\Http\Controllers\TrajetController;

// Étape 4 du wizard
Route::middleware(['auth','wizard.step:etape4'])->group(function () {
    Route::get('/inscription/etape-4', function () {
        return Inertia::render('Wizard/Etape4Trajet');
    })->name('inscription.etape4');

    Route::post('/inscription/etape-4', [TrajetController::class, 'store']);
    
});

//Étape 5 du wizard
Route::middleware(['auth','wizard.step:etape5'])->group(function () {
    Route::get('/inscription/etape-5', function () {
        return Inertia::render('Wizard/Etape5Notes');
    })->name('inscription.etape5');

    Route::post('/inscription/etape-5', [NoteController::class, 'store']);
});
//Étape 6 du wizard
Route::middleware(['auth','wizard.step:etape6'])->group(function () {
    Route::get('/inscription/etape-6', function () {
        return Inertia::render('Wizard/Etape6Absence');
    })->name('inscription.etape6');

    Route::post('/inscription/etape-6', [AbsenceController::class, 'storeuser']);
});

//routesa pour notes cote user
Route::middleware(['auth'])->group(function () {
    Route::get('/notes', function () {
        return Inertia::render('Note'); // Page Vue.js
    })->name('notes');

    // Routes API pour SPA
    Route::get('/notes-data', [NoteController::class, 'index']);
    Route::post('/notes-data', [NoteController::class, 'store']);
    Route::put('/notes-data/{note}', [NoteController::class, 'store']); // update via updateOrCreate
});
//routes pour santés coté user 

Route::middleware(['auth'])->group(function () {
    Route::get('/sante', function () {
        return Inertia::render('Sante');
    })->name('sante');

    Route::get('/sante-data', [SanteController::class, 'index']);
    Route::post('/sante-data', [SanteController::class, 'store']);
});
//routes trajet coté user
Route::middleware(['auth'])->group(function () {

    // 1️⃣ Page Vue (Inertia)
    Route::get('/trajet', function () {
        return Inertia::render('Trajet'); // ton composant Vue
    })->name('trajet');

    // 2️⃣ API JSON pour récupérer le trajet de l'utilisateur
    Route::get('/trajet-data', [TrajetController::class, 'index']); // renvoie le trajet actuel

    // 3️⃣ API JSON pour créer un trajet (POST)
    Route::post('/trajet-data', [TrajetController::class, 'store']);

    // 4️⃣ API JSON pour modifier le trajet existant (PUT)
    Route::put('/trajet-data/{trajet}', [TrajetController::class, 'update']);
});

//ELEVE+FAMILLE FUSIONNER
Route::middleware(['auth'])->group(function () {
    Route::get('/info-perso', function () {
        return Inertia::render('Profil');
    })->name('info-perso');
});

// Liste des élèves
Route::get('/admin/eleves', function () {
    return Inertia::render('Eleves/EleveList');
})->middleware(['auth', 'admin'])->name('admin.eleves');

// Détails d’un élève
Route::get('/admin/eleves/{id}', function ($id) {
    return Inertia::render('Eleves/ProfilEleve', ['id' => $id]);
})->middleware(['auth', 'admin'])->name('admin.eleves.show');

// API pour les données
Route::get('/admin/eleves-data', [EleveController::class, 'all']);
Route::get('/admin/eleves/{id}/details', [EleveController::class, 'getDetails']);
//routes pour les decrochage
use App\Http\Controllers\PredictionController;

Route::middleware(['auth','admin'])->group(function () {
    // Page Inertia (vue admin)
    Route::get('/admin/predictions', function () {
        return Inertia::render('Prediction');
    })->name('admin.predictions');

    // Route JSON pour récupérer les prédictions (calculées en PHP)
    Route::get('/admin/predictions-data', [PredictionController::class, 'index']);
});
//routes pour dashboard
use App\Http\Controllers\AdminController;

Route::get('/admin/dashboard-stats', [AdminController::class, 'dashboardStats']);
Route::get('/admin/dashboard-stats', [AdminController::class, 'stats'])
    ->middleware(['auth', 'admin']);

//importation eleve format csv/xlsx
Route::post('/admin/eleves/import', [EleveController::class, 'import'])->name('admin.eleves.import');
//envoie de mail 
Route::post('/admin/contacter-eleve', [App\Http\Controllers\EleveController::class, 'contacterEleve']);
//route pour le dashboard de l'élève
Route::get('/dashboard-data', [EleveController::class, 'dashboard'])->middleware('auth')->name('eleve.dashboard');
//route modification matricule
Route::middleware(['auth', 'admin'])->put('/admin/eleves/{id}/matricule', [EleveController::class, 'updateMatricule']);
//supprimer eleves 
Route::delete('/admin/eleves/{id}', [EleveController::class, 'destroy'])->name('admin.eleves.destroy');





require __DIR__.'/auth.php';
