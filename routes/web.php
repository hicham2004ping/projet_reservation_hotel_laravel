<?php
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\nc;
Route::middleware([AuthMiddleware::class])->group(function () {
Route::get('/reservation', [nc::class, 'afficher'])->name('reservation');
Route::post('/reservation', [nc::class, 'reserver'])->name('reservation.submit');
});
Route::get('/login', function () {
    return view('login');
});
Route::post('/login', [nc::class, 'authentification']);
Route::get('/inscription', [nc::class, 'enregistrer']);
Route::post('/inscription', [nc::class, 'sauvgarder']);
Route::get('/success', function () {
    return view('success');
})->name('reservation.success');
route::get('/',[nc::class,'acceuille']);