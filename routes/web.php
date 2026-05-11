<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\TuteurController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\EvaluationController;

// ── Public ──────────────────────────────────────────────
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactEnvoyer'])->name('contact.envoyer');
Route::get('/tuteurs', [PageController::class, 'tuteurs'])->name('tuteurs.index');
Route::get('/tuteurs/{id}', [PageController::class, 'tuteurProfile'])->name('tuteurs.show');

// ── Auth ─────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Tutoré ────────────────────────────────────────────────
Route::middleware(['auth', 'role:tutoré'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboardStudent'])->name('dashboard');

    // Demandes CRUD
    Route::get('/demande', [DemandeController::class, 'index'])->name('demande.index');
    Route::get('/demande/create', [DemandeController::class, 'create'])->name('demande.create');
    Route::post('/demande', [DemandeController::class, 'store'])->name('demande.store');
    Route::get('/demande/{id}', [DemandeController::class, 'show'])->name('demande.show');
    Route::get('/demande/{id}/edit', [DemandeController::class, 'edit'])->name('demande.edit');
    Route::put('/demande/{id}', [DemandeController::class, 'update'])->name('demande.update');
    Route::delete('/demande/{id}', [DemandeController::class, 'destroy'])->name('demande.destroy');

    // Evaluations CRUD
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluations/create', [EvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/evaluations/{id}', [EvaluationController::class, 'show'])->name('evaluations.show');
    Route::get('/evaluations/{id}/edit', [EvaluationController::class, 'edit'])->name('evaluations.edit');
    Route::put('/evaluations/{id}', [EvaluationController::class, 'update'])->name('evaluations.update');
    Route::delete('/evaluations/{id}', [EvaluationController::class, 'destroy'])->name('evaluations.destroy');
});

// ── Tuteur ────────────────────────────────────────────────
Route::middleware(['auth', 'role:tuteur'])->group(function () {
    Route::get('/tutor/dashboard', [TuteurController::class, 'dashboard'])->name('tutor.dashboard');
    Route::get('/tutor/candidature', [TuteurController::class, 'showCandidature'])->name('tutor.candidature');
    Route::post('/tutor/candidature', [TuteurController::class, 'storeCandidature'])->name('tutor.candidature.store');
    Route::post('/tutor/demande/{id}/accept', [TuteurController::class, 'acceptDemande'])->name('tutor.demande.accept');
    Route::post('/tutor/demande/{id}/refuse', [TuteurController::class, 'refuseDemande'])->name('tutor.demande.refuse');

    // Sessions CRUD
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{id}', [SessionController::class, 'show'])->name('sessions.show');
    Route::get('/sessions/{id}/edit', [SessionController::class, 'edit'])->name('sessions.edit');
    Route::put('/sessions/{id}', [SessionController::class, 'update'])->name('sessions.update');
    Route::delete('/sessions/{id}', [SessionController::class, 'destroy'])->name('sessions.destroy');
});

// ── Admin ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/tuteur/{id}/valider', [AdminController::class, 'validerTuteur'])->name('admin.tuteur.valider');
    Route::post('/admin/tuteur/{id}/refuser', [AdminController::class, 'refuserTuteur'])->name('admin.tuteur.refuser');
    Route::get('/admin/utilisateurs', [AdminController::class, 'utilisateurs'])->name('admin.utilisateurs');
    Route::post('/admin/utilisateurs/{id}/suspendre', [AdminController::class, 'suspendreUtilisateur'])->name('admin.utilisateur.suspendre');
    Route::delete('/admin/utilisateurs/{id}', [AdminController::class, 'supprimerUtilisateur'])->name('admin.utilisateur.supprimer');
    Route::get('/admin/sessions', [AdminController::class, 'sessions'])->name('admin.sessions');

    // Matieres CRUD
    Route::get('/admin/matieres', [MatiereController::class, 'index'])->name('matieres.index');
    Route::get('/admin/matieres/create', [MatiereController::class, 'create'])->name('matieres.create');
    Route::post('/admin/matieres', [MatiereController::class, 'store'])->name('matieres.store');
    Route::get('/admin/matieres/{id}', [MatiereController::class, 'show'])->name('matieres.show');
    Route::get('/admin/matieres/{id}/edit', [MatiereController::class, 'edit'])->name('matieres.edit');
    Route::put('/admin/matieres/{id}', [MatiereController::class, 'update'])->name('matieres.update');
    Route::delete('/admin/matieres/{id}', [MatiereController::class, 'destroy'])->name('matieres.destroy');
});
