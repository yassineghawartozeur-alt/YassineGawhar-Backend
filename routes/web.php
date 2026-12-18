<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Back\PostController;
use App\Http\Controllers\Back\TestimonialController;

Route::get('/', [FrontController::class, 'index'])->name('home');

Route::get('/about', [FrontController::class, 'about'])->name('about');

Route::get('/services', [FrontController::class, 'services'])->name('services');

Route::get('/blog', [FrontController::class, 'blog'])->name('blog');

Route::get('/contact', [FrontController::class, 'contact'])->name('contact');

// Dashboard sécurisé
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('back.dashboard');
    })->name('dashboard');

    Route::resource('posts', PostController::class)
        ->names('posts');

    Route::resource('testimonials', TestimonialController::class)
        ->names('testimonials');

});

require __DIR__.'/auth.php';