<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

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

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
Route::view('/pos', 'pos')
    ->middleware(['auth'])
    ->name('pos');

require __DIR__.'/auth.php';

Route::post('/login', [AuthenticatedSessionController::class, 'store']);
use App\Http\Controllers\POSController;

Route::get('/pos', [POSController::class, 'index'])->middleware(['auth']);


#temp
use App\Models\User;

/* Route::get('/set-cashier-role', function () {
    $user = User::where('email', 'Cashier@zentro.io.ph')->first();

    if (!$user) {
        return 'User not found.';
    }

    $user->role = 'cashier';
    $user->save();

    return 'Cashier role set successfully!';
*/ 