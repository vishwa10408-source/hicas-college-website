<?php

use App\Http\Controllers\Public\EnquiryController;
use App\Http\Controllers\Public\LegacyRedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website - B.Sc. IT Department
|--------------------------------------------------------------------------
| Every route has a name (->name('about')). Views link with route('about'),
| so a URL can be changed here once without editing any page.
|
| The pages are plain content, so Route::view() shows the Blade view directly.
| Their content comes from the database (App\Support\SiteContent, module M2),
| read in the views as config('department...'), config('spyder...') etc.;
| the original config/*.php files are the seed source and the fallback.
*/

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/programme', 'pages.programme')->name('programme');
Route::view('/faculty', 'pages.faculty')->name('faculty');
Route::view('/facilities', 'pages.facilities')->name('facilities');
Route::view('/events', 'pages.events')->name('events');
Route::view('/hilaricas', 'pages.hilaricas')->name('hilaricas');   // cultural fest (config/hilaricas.php)
Route::view('/spyder', 'pages.spyder')->name('spyder');            // technical symposium (config/spyder.php)
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/achievements', 'pages.achievements')->name('achievements');
Route::view('/student-life', 'pages.student-life')->name('student-life');
Route::view('/careers', 'pages.careers')->name('careers');
Route::view('/news', 'pages.news')->name('news');
Route::view('/contact', 'pages.contact')->name('contact');

// Contact page enquiry form (M4): CSRF-protected POST; spam, rate and duplicate checks in the controller
Route::post('/contact', [EnquiryController::class, 'store'])->name('contact.enquiry');

/*
| Addresses from the previous college-wide website. They redirect permanently
| (301) to the closest page of the new department site, so old bookmarks and
| search results keep working.
*/
Route::permanentRedirect('/academics', '/programme');
Route::permanentRedirect('/admissions', '/programme#admissions');
Route::permanentRedirect('/placements', '/careers');
Route::permanentRedirect('/alumni', '/careers');
Route::permanentRedirect('/departments', '/about');
Route::permanentRedirect('/departments/{slug}', '/about')->where('slug', '[A-Za-z0-9-]+');
Route::permanentRedirect('/announcements', '/news');
Route::permanentRedirect('/calendar', '/events');
Route::permanentRedirect('/highlights', '/achievements');

foreach (['college-life', 'campus-life'] as $oldPage) {
    Route::permanentRedirect('/'.$oldPage, '/student-life');
}
Route::permanentRedirect('/events/{id}', '/events')->where('id', '[0-9]+');
Route::permanentRedirect('/search', '/');

/*
| Old addresses from the static site (/about.html, /index.html) redirect
| permanently to the clean URLs above.
|
| Security: the pattern allows only letters, digits, "-" and "_", with single "/"
| between segments. No dots and no leading "//", so it can never be abused to
| redirect visitors to another website (an "open redirect").
*/
Route::get('/{path}.html', LegacyRedirectController::class)
    ->where('path', '[A-Za-z0-9_-]+(/[A-Za-z0-9_-]+)*')
    ->name('legacy.redirect');
