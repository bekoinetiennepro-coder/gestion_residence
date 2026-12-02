<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\ResidenceOnboardingController;
use App\Http\Controllers\Admin\ResidenceController as AdminResidenceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\RoomPhotoController;
use App\Http\Controllers\RatePlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $residences = $request->user()
        ->ownedResidences()
        ->latest()
        ->get();

    return view('dashboard', compact('residences'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // Configuration initiale de la résidence
    Route::get('/onboarding/residence', [ResidenceOnboardingController::class, 'create'])
        ->name('onboarding.residence.create');

    Route::post('/onboarding/residence', [ResidenceOnboardingController::class, 'store'])
        ->name('onboarding.residence.store');


    // ADMINISTRATION : réservée au super administrateur
   // ADMIN routes, independent from residence.approved
    Route::prefix('admin')->name('admin.')->middleware('super.admin')->group(function () {

        // Dashboard administrateur
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Gestion des résidences
        Route::get('/residences', [AdminResidenceController::class, 'index'])
            ->name('residences.index');

        Route::get('/residences/{residence}', [AdminResidenceController::class, 'show'])
            ->name('residences.show');

        Route::post('/residences/{residence}/approve', [AdminResidenceController::class, 'approve'])
            ->name('residences.approve');

        Route::post('/residences/{residence}/reject', [AdminResidenceController::class, 'reject'])
            ->name('residences.reject');
    });

    // MODULES DE GESTION : uniquement pour les résidences approuvées
    Route::middleware('residence.approved')->group(function () {

        Route::resource('residences.buildings', BuildingController::class)
            ->except(['show']);

        Route::resource('residences.buildings.floors', FloorController::class)
            ->except(['show']);

        Route::resource('residences.room-types', RoomTypeController::class)
            ->except(['show']);
        
        Route::resource('residences.rate-plans', RatePlanController::class)
           ->except(['show']);

        Route::resource('residences.rooms', RoomController::class);
        Route::prefix('residences/{residence}/rooms/{room}/photos')
            ->name('residences.rooms.photos.')
            ->controller(RoomPhotoController::class)
            ->group(function () {
                Route::post('/', 'store')->name('store');
                Route::patch('/{photo}/cover', 'cover')->name('cover');
                Route::patch('/reorder', 'reorder')->name('reorder');
                Route::delete('/{photo}', 'destroy')->name('destroy');
            });
            
        Route::resource('residences.amenities', AmenityController::class)
            ->except(['show']);
    });

});


require __DIR__.'/auth.php';
