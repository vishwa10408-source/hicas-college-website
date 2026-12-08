<?php

use App\Http\Controllers\Public\DepartmentController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LegacyRedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
| Every route has a name (->name('about')). Views link with route('about'),
| so a URL can be changed here once without editing any page.
|
| Route::view() shows a Blade view directly - used for pages that are
| plain content. Pages that need logic go through a controller.
*/

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/academics', 'pages.academics')->name('academics');
Route::view('/admissions', 'pages.admissions')->name('admissions');
Route::view('/placements', 'pages.placements')->name('placements');
Route::view('/facilities', 'pages.facilities')->name('facilities');

Route::view('/departments', 'pages.departments')->name('departments');
Route::get('/departments/{slug}', [DepartmentController::class, 'show'])
    ->whereIn('slug', DepartmentController::SLUGS)
    ->name('departments.show');

Route::view('/events', 'pages.events')->name('events');
Route::get('/events/{id}', [EventController::class, 'show'])
    ->whereIn('id', EventController::IDS)
    ->name('events.show');

Route::view('/announcements', 'pages.announcements')->name('announcements');
Route::view('/calendar', 'pages.calendar')->name('calendar');
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/highlights', 'pages.highlights')->name('highlights');
Route::view('/achievements', 'pages.achievements')->name('achievements');

Route::view('/college-life', 'pages.college-life')->name('college-life');
Route::view('/campus-life', 'pages.campus-life')->name('campus-life');
Route::view('/student-life', 'pages.student-life')->name('student-life');
Route::view('/alumni', 'pages.alumni')->name('alumni');

Route::view('/search', 'pages.search')->name('search');
Route::view('/contact', 'pages.contact')->name('contact');

/*
| Old addresses from the static site (/about.html, /events/1.html, /index.html)
| redirect permanently to the new clean URLs.
|
| Security: the pattern allows only letters, digits, "-" and "_", with single "/"
| between segments. No dots and no leading "//", so it can never be abused to
| redirect visitors to another website (an "open redirect").
*/
Route::get('/{path}.html', LegacyRedirectController::class)
    ->where('path', '[A-Za-z0-9_-]+(/[A-Za-z0-9_-]+)*')
    ->name('legacy.redirect');
