<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthAdminController;
use App\Http\Controllers\Api\AuthCitoyenController;
use App\Http\Controllers\Api\SinistreController;
use App\Http\Controllers\Api\TypeSinistreController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UtilisateurController;

// ── Routes publiques ──────────────────────────────────────────
// Types de sinistres (pour le formulaire)
Route::get('/types-sinistres', [TypeSinistreController::class, 'index']);

// Signalement anonyme (sans compte)
Route::post('/sinistres', [SinistreController::class, 'store']);

// Auth Admin
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthAdminController::class, 'login']);
});

// Auth Citoyen
Route::prefix('citoyen')->group(function () {
    Route::post('/register', [AuthCitoyenController::class, 'register']);
    Route::post('/login',    [AuthCitoyenController::class, 'login']);
});

// ── Routes protégées Citoyen ──────────────────────────────────
Route::middleware(['auth:sanctum'])->prefix('citoyen')->group(function () {
    Route::post('/logout',     [AuthCitoyenController::class, 'logout']);
    Route::get('/me',          [AuthCitoyenController::class, 'me']);
    Route::get('/mes-sinistres', [SinistreController::class, 'mesSinistres']);
    Route::post('/sinistres',  [SinistreController::class, 'store']);
});

// ── Routes protégées Admin ────────────────────────────────────
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::post('/logout',  [AuthAdminController::class, 'logout']);
    Route::get('/me',       [AuthAdminController::class, 'me']);

    // Sinistres
    Route::get('/sinistres',                    [SinistreController::class, 'index']);
    Route::get('/sinistres/{sinistre}',         [SinistreController::class, 'show']);
    Route::patch('/sinistres/{sinistre}/statut',[SinistreController::class, 'updateStatut']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/carte', [DashboardController::class, 'carte']);
});

// Gestion utilisateurs (admin)
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::get('/utilisateurs',                    [UtilisateurController::class, 'index']);
    Route::post('/utilisateurs/admins',            [UtilisateurController::class, 'storeAdmin']);
    Route::put('/utilisateurs/admins/{admin}',     [UtilisateurController::class, 'updateAdmin']);
    Route::delete('/utilisateurs/admins/{admin}',  [UtilisateurController::class, 'destroyAdmin']);
    Route::patch('/utilisateurs/citoyens/{citoyen}/toggle', [UtilisateurController::class, 'toggleCitoyen']);
    Route::delete('/utilisateurs/citoyens/{citoyen}',       [UtilisateurController::class, 'destroyCitoyen']);
});

Route::put('/profil', [AuthAdminController::class, 'updateProfil']);