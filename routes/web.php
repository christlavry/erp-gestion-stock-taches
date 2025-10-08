<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
//use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\StockController;
//use App\Http\Controllers\ProductController;
use App\Http\Controllers\RHController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ComptableController;
//use App\Http\Controllers\FactureController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Routes Authentifiées (Tous les utilisateurs connectés)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard principal
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes Admin (role: admin)
|--------------------------------------------------------------------------
*/

// Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
//     // Dashboard Admin
//     Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

//     // Gestion des utilisateurs
//     Route::resource('users', UserController::class);

//     // Gestion des rôles utilisateurs
//     Route::get('/users/{user}/roles', [UserRoleController::class, 'edit'])->name('users.roles.edit');
//     Route::put('/users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');

//     // Rapports et statistiques
//     Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
//     Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
//     Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
// });

/*
|--------------------------------------------------------------------------
| Routes Storekeeper (role: storekeeper)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:storekeeper'])->prefix('stock')->name('stock.')->group(function () {
    // Dashboard Stock
    Route::get('/dashboard', [StockController::class, 'index'])->name('dashboard');

    // Gestion des produits
   // Route::resource('products', ProductController::class);

    // Mouvements de stock
    Route::get('/movements', [StockController::class, 'movements'])->name('movements');
    Route::post('/movements', [StockController::class, 'storeMovement'])->name('movements.store');

    // Inventaires
    Route::get('/inventory', [StockController::class, 'inventory'])->name('inventory');
    Route::post('/inventory', [StockController::class, 'storeInventory'])->name('inventory.store');

    // Alertes de stock
    Route::get('/alerts', [StockController::class, 'alerts'])->name('alerts');

    // Commandes fournisseurs
    Route::get('/orders', [StockController::class, 'orders'])->name('orders');
    Route::post('/orders', [StockController::class, 'storeOrder'])->name('orders.store');
});

/*
|--------------------------------------------------------------------------
| Routes RH (role: rh)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:rh'])->prefix('rh')->name('rh.')->group(function () {
    // Dashboard RH
    Route::get('/dashboard', [RHController::class, 'index'])->name('dashboard');

    // Gestion des employés
    //Route::resource('employees', EmployeeController::class);

    // Présences
    Route::get('/attendances', [RHController::class, 'attendances'])->name('attendances');
    Route::post('/attendances', [RHController::class, 'storeAttendance'])->name('attendances.store');

    // Congés
    Route::get('/leaves', [RHController::class, 'leaves'])->name('leaves');
    Route::post('/leaves', [RHController::class, 'storeLeave'])->name('leaves.store');
    Route::put('/leaves/{leave}/approve', [RHController::class, 'approveLeave'])->name('leaves.approve');
    Route::put('/leaves/{leave}/reject', [RHController::class, 'rejectLeave'])->name('leaves.reject');

    // Paie
    Route::get('/payroll', [RHController::class, 'payroll'])->name('payroll');
    Route::post('/payroll/generate', [RHController::class, 'generatePayroll'])->name('payroll.generate');

    // Rapports RH
    Route::get('/reports', [RHController::class, 'reports'])->name('reports');
});

/*
|--------------------------------------------------------------------------
| Routes Comptable (role: comptable)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:comptable'])->prefix('comptable')->name('comptable.')->group(function () {
    // Dashboard Comptabilité
    Route::get('/dashboard', [ComptableController::class, 'index'])->name('dashboard');

    // Factures
   // Route::resource('factures', FactureController::class);

    // Paiements
    Route::get('/payments', [ComptableController::class, 'payments'])->name('payments');
    Route::post('/payments', [ComptableController::class, 'storePayment'])->name('payments.store');

    // Dépenses
    Route::get('/expenses', [ComptableController::class, 'expenses'])->name('expenses');
    Route::post('/expenses', [ComptableController::class, 'storeExpense'])->name('expenses.store');

    // Bilan comptable
    Route::get('/balance', [ComptableController::class, 'balance'])->name('balance');

    // Rapports financiers
    Route::get('/reports', [ComptableController::class, 'reports'])->name('reports');
    Route::get('/reports/monthly', [ComptableController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('/reports/annual', [ComptableController::class, 'annualReport'])->name('reports.annual');
});

/*
|--------------------------------------------------------------------------
| Routes Multi-Rôles (admin + rh)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,rh'])->prefix('shared')->name('shared.')->group(function () {
    // Rapports partagés entre Admin et RH
    Route::get('/employee-reports', function () {
        return view('shared.employee-reports');
    })->name('employee.reports');
});

/*
|--------------------------------------------------------------------------
| Routes Multi-Rôles (admin + comptable)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,comptable'])->prefix('finance')->name('finance.')->group(function () {
    // Rapports financiers partagés
    Route::get('/overview', function () {
        return view('finance.overview');
    })->name('overview');
});

/*
|--------------------------------------------------------------------------
| Routes Multi-Rôles (admin + storekeeper)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,storekeeper'])->prefix('warehouse')->name('warehouse.')->group(function () {
    // Gestion des entrepôts
    Route::get('/warehouses', function () {
        return view('warehouse.index');
    })->name('index');
});

/*
|--------------------------------------------------------------------------
| Routes pour Utilisateur Simple (role: user)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    // Dashboard utilisateur simple
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Consulter son profil
    Route::get('/my-profile', function () {
        return view('user.profile');
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Routes API (si nécessaire)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('api')->name('api.')->group(function () {
    // Statistiques pour le dashboard
    Route::get('/stats', [AdminController::class, 'stats'])->name('stats');

    // Export de données
    //Route::get('/export/users', [UserController::class, 'export'])->name('export.users');
   // Route::get('/export/products', [ProductController::class, 'export'])->name('export.products');
});

// Charger les routes d'authentification (Breeze/Jetstream)
require __DIR__.'/auth.php';