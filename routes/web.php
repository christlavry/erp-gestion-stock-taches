<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\admincontroller as ControllersAdmincontroller;
use App\Http\Controllers\StockController;
use App\Http\Controllers\RHController;
use App\Http\Controllers\ComptableController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserRoleController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return view('welcome');
// });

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

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes Admin (role: admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ControllersAdmincontroller::class, 'index'])->name('dashboard');

    // Gestion des utilisateurs
    Route::resource('users', ControllersAdmincontroller::class);

    // Gestion des rôles
    // Route::get('/users/{user}/roles', [UserRoleController::class, 'edit'])->name('users.roles.edit');
    // Route::put('/users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');

    // Rapports et paramètres
    Route::get('/reports', [ControllersAdmincontroller::class, 'reports'])->name('reports');
    Route::get('/settings', [ControllersAdmincontroller::class, 'settings'])->name('settings');
    Route::put('/settings', [ControllersAdmincontroller::class, 'updateSettings'])->name('settings.update');

    // API interne admin
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/stats', [ControllersAdmincontroller::class, 'stats'])->name('stats');
    });
});

/*
|--------------------------------------------------------------------------
| Routes Stock (role: storekeeper)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:storekeeper'])->prefix('stock')->name('stock.')->group(function () {
    Route::get('/dashboard', [StockController::class, 'index'])->name('dashboard');
    Route::get('/movements', [StockController::class, 'movements'])->name('movements');
    Route::post('/movements', [StockController::class, 'storeMovement'])->name('movements.store');
    Route::get('/inventory', [StockController::class, 'inventory'])->name('inventory');
    Route::post('/inventory', [StockController::class, 'storeInventory'])->name('inventory.store');
    Route::get('/alerts', [StockController::class, 'alerts'])->name('alerts');
    Route::get('/orders', [StockController::class, 'orders'])->name('orders');
    Route::post('/orders', [StockController::class, 'storeOrder'])->name('orders.store');
});

/*
|--------------------------------------------------------------------------
| Routes RH (role: rh)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:rh'])->prefix('rh')->name('rh.')->group(function () {
    Route::get('/dashboard', [RHController::class, 'index'])->name('dashboard');
    Route::get('/attendances', [RHController::class, 'attendances'])->name('attendances');
    Route::post('/attendances', [RHController::class, 'storeAttendance'])->name('attendances.store');
    Route::get('/leaves', [RHController::class, 'leaves'])->name('leaves');
    Route::post('/leaves', [RHController::class, 'storeLeave'])->name('leaves.store');
    Route::put('/leaves/{leave}/approve', [RHController::class, 'approveLeave'])->name('leaves.approve');
    Route::put('/leaves/{leave}/reject', [RHController::class, 'rejectLeave'])->name('leaves.reject');
    Route::get('/payroll', [RHController::class, 'payroll'])->name('payroll');
    Route::post('/payroll/generate', [RHController::class, 'generatePayroll'])->name('payroll.generate');
    Route::get('/reports', [RHController::class, 'reports'])->name('reports');
});

/*
|--------------------------------------------------------------------------
| Routes Comptable (role: comptable)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:comptable'])->prefix('comptable')->name('comptable.')->group(function () {
    Route::get('/dashboard', [ComptableController::class, 'index'])->name('dashboard');
    Route::get('/payments', [ComptableController::class, 'payments'])->name('payments');
    Route::post('/payments', [ComptableController::class, 'storePayment'])->name('payments.store');
    Route::get('/expenses', [ComptableController::class, 'expenses'])->name('expenses');
    Route::post('/expenses', [ComptableController::class, 'storeExpense'])->name('expenses.store');
    Route::get('/balance', [ComptableController::class, 'balance'])->name('balance');
    Route::get('/reports', [ComptableController::class, 'reports'])->name('reports');
    Route::get('/reports/monthly', [ComptableController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('/reports/annual', [ComptableController::class, 'annualReport'])->name('reports.annual');
});

/*
|--------------------------------------------------------------------------
| Routes Multi-Rôles
|--------------------------------------------------------------------------
*/

// Admin + RH
Route::middleware(['auth', 'role:admin,rh'])->prefix('shared')->name('shared.')->group(function () {
    Route::get('/employee-reports', fn() => view('shared.employee-reports'))->name('employee.reports');
});

// Admin + Comptable
Route::middleware(['auth', 'role:admin,comptable'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/overview', fn() => view('finance.overview'))->name('overview');
});

// Admin + Storekeeper
Route::middleware(['auth', 'role:admin,storekeeper'])->prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/warehouses', fn() => view('warehouse.index'))->name('index');
});

/*
|--------------------------------------------------------------------------
| Routes Utilisateur simple (role: user)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', fn() => view('user.dashboard'))->name('dashboard');
    Route::get('/my-profile', fn() => view('user.profile'))->name('profile');
});

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
