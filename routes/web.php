<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ServiceController::class, 'index'])->name('index');
    Route::get('{services:slug}', [\App\Http\Controllers\ServiceController::class, 'show'])->name('show');
});

Route::get('/about', [\App\Http\Controllers\AboutController::class, 'index'])->name('about');
Route::get('/partners', [\App\Http\Controllers\PartnersController::class, 'index'])->name('partners');
Route::get('/cases', [\App\Http\Controllers\CasesController::class, 'index'])->name('cases.index');
Route::get('/contacts', [\App\Http\Controllers\ContactsController::class, 'index'])->name('contacts');
Route::get('/policy', [\App\Http\Controllers\PolicyController::class, 'index'])->name('policy');
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog');

// Route::get('/b2b', [\App\Http\Controllers\B2bController::class, 'index'])->name('b2b');
// Route::get('/technical-support', [\App\Http\Controllers\SupportController::class, 'index'])->name('technical-support');
// Route::get('/bitrix', [\App\Http\Controllers\BitrixController::class, 'index'])->name('bitrix');
// Route::get('/cases/{slug}', [\App\Http\Controllers\CasesController::class, 'show'])->name('cases.show');

Route::get('/api/form/fields', [\App\Http\Controllers\ProjectFormController::class, 'fields']);
Route::post('/api/form/submit', [\App\Http\Controllers\ProjectFormController::class, 'submit']);
Route::get('/api/menu', [\App\Http\Controllers\MenuController::class, 'index']);
Route::get('/api/footer-services', [\App\Http\Controllers\FooterServiceController::class, 'index']);
Route::get('/api/footer-contacts', [\App\Http\Controllers\FooterContactController::class, 'index']);
