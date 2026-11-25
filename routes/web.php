<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentTypeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketProcessingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mes demandes (tous les rôles)
    Route::get('/mes-demandes', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::patch('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    // Traitement des tickets (ingénieurs et admin)
    Route::middleware('can:handle-tickets')->group(function () {
        Route::get('/traitement', [TicketProcessingController::class, 'index'])->name('tickets.processing');
        Route::patch('/traitement/{ticket}/prendre', [TicketProcessingController::class, 'take'])->name('tickets.processing.take');
        Route::patch('/traitement/{ticket}/cloturer', [TicketProcessingController::class, 'close'])->name('tickets.processing.close');
        Route::patch('/traitement/{ticket}/annuler', [TicketProcessingController::class, 'cancel'])->name('tickets.processing.cancel');
    });

    // Administration
    Route::middleware('can:admin')->group(function () {
        // Catégories et types d'incidents
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::post('/categories/{category}/types', [IncidentTypeController::class, 'store'])->name('incident-types.store');
        Route::put('/types/{incidentType}', [IncidentTypeController::class, 'update'])->name('incident-types.update');
        Route::delete('/types/{incidentType}', [IncidentTypeController::class, 'destroy'])->name('incident-types.destroy');

        // Rôles
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        // Utilisateurs
        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::put('/utilisateurs/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/utilisateurs/{user}/statut', [UserController::class, 'toggle'])->name('users.toggle');
        Route::delete('/utilisateurs/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});