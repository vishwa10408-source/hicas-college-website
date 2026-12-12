<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel routes
|--------------------------------------------------------------------------
| Loaded from bootstrap/app.php with the "web" middleware (sessions, CSRF),
| the /admin URL prefix and the "admin." route-name prefix.
|
| Security:
| - Signed-out visitors only reach the login page; everything else needs
|   "auth" (signed in) + "admin" (users.is_admin = true).
| - Every form posts with a CSRF token (@csrf); Laravel rejects posts without one.
| - Logout is POST-only, so a link on another site cannot sign an admin out.
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
