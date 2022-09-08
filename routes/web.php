<?php

use App\Http\Controllers\Collecte\CollectController;
use App\Http\Controllers\Collecte\EnvelopeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function() { return redirect('/dashboard'); });




Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

// Collecte
    Route::resource('/envelopes', EnvelopeController::class);
    Route::get('/check', [CollectController::class, 'check']);
    Route::get('/generatedata', [CollectController::class, 'generatedata']);
    Route::get('/semaines', [CollectController::class, 'weeks']);
    Route::get('/periode/{period}/semaine/{week}', [CollectController::class, 'blocs']);
    Route::get('/blocs/{bloc}', [CollectController::class, 'collect']);
    Route::post('/collect/{bloc}', [CollectController::class, 'storeCollect']);

    Route::get('/mystero', function () {
        return view('mystero.index');
    })->name('mystero');

});
