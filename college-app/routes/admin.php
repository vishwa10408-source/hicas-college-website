<?php

use App\Admin\AdminPanel;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Support\PageContent;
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
| - Module, page and settings names are limited to the registered ones (anything
|   else is a 404), and ids to whole numbers.
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// auth.session: after a password change, other sessions of the account are signed out
Route::middleware(['auth', 'auth.session', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // list modules (faculty, notices, gallery ...): add, view, edit, delete - App\Admin\Resources
    Route::controller(ResourceController::class)
        ->prefix('/content/{resource}')
        ->name('resources.')
        ->where(['resource' => implode('|', array_map('preg_quote', array_keys(AdminPanel::resources()))), 'id' => '[0-9]+'])
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

    // single-value forms (department profile, contact details, SPYDER, HiLARICAS ...) - App\Admin\Settings
    Route::controller(SettingsController::class)
        ->prefix('/settings/{page}')
        ->name('settings.')
        ->where(['page' => implode('|', array_map('preg_quote', array_keys(AdminPanel::settingsPages())))])
        ->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
        });

    // page text, banners and page photos - App\Admin\PageEditor
    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::controller(PageController::class)
        ->prefix('/pages/{page}')
        ->name('pages.')
        ->where(['page' => implode('|', array_map('preg_quote', array_keys(PageContent::PAGES)))])
        ->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
        });

    // inbox: enquiries from the Contact page form (M4) - view, search, mark read / unread, delete
    Route::controller(EnquiryController::class)
        ->prefix('/enquiries')
        ->name('enquiries.')
        ->whereNumber('enquiry')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{enquiry}', 'show')->name('show');
            Route::patch('/{enquiry}/read', 'markRead')->name('read');
            Route::patch('/{enquiry}/unread', 'markUnread')->name('unread');
            Route::delete('/{enquiry}', 'destroy')->name('destroy');
        });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
