<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\MedicationScheduleController;
use App\Http\Controllers\MedicationIntakeController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\ProfileController;
// Page d'accueil
Route::get('/', function () {
    return view('home');
})->name('home');

// Inscription
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.authenticate');

// Pages accessibles uniquement après connexion
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();

        $medicationCount = $user->medications()->count();

        $lowStockMedications = $user->medications()
            ->whereColumn('stock_quantity', '<=', 'stock_alert_threshold')
            ->orderBy('stock_quantity')
            ->get();

        $lowStockCount = $lowStockMedications->count();

        return view('dashboard', compact(
            'medicationCount',
            'lowStockCount',
            'lowStockMedications'
        ));
    })->name('dashboard');

    // Gestion des médicaments
    Route::resource('medications', MedicationController::class)
        ->except(['show']);

    // Gestion des rappels
    Route::resource('schedules', MedicationScheduleController::class)
        ->except(['show']);

    // Déconnexion
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    // Suivi des prises
Route::get('/intakes', [MedicationIntakeController::class, 'index'])
    ->name('intakes.index');

Route::patch('/intakes/{intake}/taken', [MedicationIntakeController::class, 'taken'])
    ->name('intakes.taken');

Route::patch('/intakes/{intake}/postpone', [MedicationIntakeController::class, 'postpone'])
    ->name('intakes.postpone');

Route::patch('/intakes/{intake}/missed', [MedicationIntakeController::class, 'missed'])
    ->name('intakes.missed');
Route::get('/history', [MedicationIntakeController::class, 'history'])
        ->name('intakes.history');


Route::get('/family', [FamilyMemberController::class, 'index'])
    ->name('family.index');

Route::post('/family', [FamilyMemberController::class, 'store'])
    ->name('family.store');

Route::delete('/family/{familyMember}', [FamilyMemberController::class, 'destroy'])
    ->name('family.destroy');

Route::get('/statistics', [StatisticsController::class, 'index'])
    ->name('statistics.index');

Route::get('/profile', [ProfileController::class, 'edit'])
    ->name('profile.edit');

Route::patch('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');

Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
    ->name('profile.password');
Route::post('/medications/{medication}/renew', [MedicationController::class, 'renew'])
    ->name('medications.renew');
});