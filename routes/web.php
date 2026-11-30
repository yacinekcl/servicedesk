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
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\NotificationController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/lues', [NotificationController::class, 'readAll'])->name('notifications.read-all');
Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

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

        // Tableau de bord admin
        Route::get('/tableau-de-bord', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Catégories et types d'incidents
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::patch('/categories/{category}/statut', [CategoryController::class, 'toggle'])->name('categories.toggle');

        Route::post('/categories/{category}/types', [IncidentTypeController::class, 'store'])->name('incident-types.store');
        Route::put('/types/{incidentType}', [IncidentTypeController::class, 'update'])->name('incident-types.update');
        Route::patch('/types/{incidentType}/statut', [IncidentTypeController::class, 'toggle'])->name('incident-types.toggle');

        // Rôles
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::patch('/roles/{role}/statut', [RoleController::class, 'toggle'])->name('roles.toggle');

        // Utilisateurs
        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::put('/utilisateurs/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/utilisateurs/{user}/statut', [UserController::class, 'toggle'])->name('users.toggle');
    });
});
