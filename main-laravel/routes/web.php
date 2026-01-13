<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Routes accessible via localhost and any domain
Route::get('/', [App\Http\Controllers\Caller\LoginController::class, 'index']);
Route::get('login', [App\Http\Controllers\Caller\LoginController::class, 'index'])->name('login');
Route::post('login', [App\Http\Controllers\Caller\LoginController::class, 'validateUser']);
Route::get('login/{driver}/start', [App\Http\Controllers\Caller\LoginController::class, 'redirectToProvider']);
Route::any('login/{driver}/callback', [App\Http\Controllers\Caller\LoginController::class, 'handleProviderCallback']);
Route::any('logout', [App\Http\Controllers\Caller\LoginController::class, 'Logout']);

Route::middleware(['auth:web'])->group(function () {
    Route::get('/calling', function () {
        return view('caller.dashboard');
    })->name('calling');
});
Route::get('html-page', [App\Http\Controllers\Caller\LoginController::class, 'html_page'])->name('html-page');

