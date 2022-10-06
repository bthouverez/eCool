<?php

use App\Http\Controllers\Collecte\CollectController;
use App\Http\Controllers\Collecte\EnvelopeController;
use App\Http\Controllers\DistancielController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
@ -15,31 +14,25 @@
|
*/

//Route::get('/', function() { return redirect('/semaines'); });
Route::get('/', function() {
    if(env('APP_DEMO')) {
        Auth::login(User::first());
        return redirect(route('mystero'));
    }
    return redirect('/dashboard');
});

Route::get('/enseignement', [DistancielController::class, 'index'])->name('distanciel');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


//    Route::get('/mystero', function () {
//        return view('mystero.index');
//    })->name('mystero');
    Route::get('/mystero', \App\Http\Livewire\Mystero::class)->name('mystero');

    Route::get('/register', function() {
        return redirect('/login');
    });
    Route::post('/register', function() {
        return redirect('/login');
    });

    // Collecte
    Route::resource('/envelopes', EnvelopeController::class);
    Route::get('/check', [CollectController::class, 'check']);
    Route::get('/generatedata', [CollectController::class, 'generatedata']);
    Route::get('/semaines', [CollectController::class, 'weeks']);
    Route::get('/periode/{period}/semaine/{week}', [CollectController::class, 'blocs']);
    Route::get('/blocs/{bloc}', [CollectController::class, 'collect']);
    Route::post('/collect/{bloc}', [CollectController::class, 'storeCollect']);

});

