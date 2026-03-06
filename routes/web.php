<?php

use App\Http\Controllers\backend\AuthController;
use App\Http\Controllers\backend\CountryController;
use App\Http\Controllers\backend\CouponController;
use App\Http\Controllers\backend\DefaultController;
use App\Http\Controllers\backend\PlanController;
use App\Http\Controllers\backend\RoleController;
use App\Http\Controllers\backend\StateController;
use App\Http\Controllers\backend\TenantController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\frontend\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend (public)
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');
Route::get('/service', [HomeController::class, 'service'])->name('home.service');
Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');
Route::get('/enquiry', [HomeController::class, 'enquiry'])->name('home.enquiry');
Route::post('/enquiry', [HomeController::class, 'storeEnquiry'])->name('home.enquiry.store');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('home.privacy-policy');
Route::get('/terms-of-use', [HomeController::class, 'termsOfUse'])->name('home.terms-of-use');
Route::get('/notice-of-practices', [HomeController::class, 'noticeOfPractices'])->name('home.notice-of-practices');
Route::get('/story/{story}', [HomeController::class, 'showStory'])->name('home.story.show');

// Backend (admin) – guest
Route::get('/admin/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');

// Backend (admin) – authenticated
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DefaultController::class, 'dashboard'])->name('dashboard');

    Route::resource('tenants', TenantController::class);
    Route::get('get-states/{country_id}', [TenantController::class, 'getStates'])->name('get-states');
    Route::resource('users', UserController::class)->except(['create', 'store']);
    Route::resource('coupons', CouponController::class);
    Route::resource('plans', PlanController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('countries', CountryController::class);
    Route::post('countries/{country}/toggle-status', [CountryController::class, 'toggleStatus'])->name('countries.toggle-status');
    Route::post('countries/{country}/toggle-rolled-out', [CountryController::class, 'toggleRolledOut'])->name('countries.toggle-rolled-out');
    Route::resource('states', StateController::class);
    Route::post('states/{state}/toggle-status', [StateController::class, 'toggleStatus'])->name('states.toggle-status');
    Route::post('states/{state}/toggle-rolled-out', [StateController::class, 'toggleRolledOut'])->name('states.toggle-rolled-out');
});
