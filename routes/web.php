<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\LicenseController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard now uses LicenseController@index to pass $licenses
Route::get('dashboard', [LicenseController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

Route::get('/license', [LicenseController::class, 'index'])->name('license.index');
Route::get('/license/create', [LicenseController::class, 'create'])->name('license.create');
Route::post('/license', [LicenseController::class, 'store'])->name('license.store');
Route::get('/license/{license}', [LicenseController::class, 'show'])->name('license.show');
Route::get('/license/{license}/edit', [LicenseController::class, 'edit'])->name('license.edit');
Route::put('/license/{license}', [LicenseController::class, 'update'])->name('license.update');
Route::delete('/license/{license}', [LicenseController::class, 'destroy'])->name('license.destroy');

require __DIR__.'/auth.php';
