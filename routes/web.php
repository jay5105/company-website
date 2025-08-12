<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use Illuminate\Http\Request;


Route::view('/', 'home')->name('home');
Route::view('/about', 'about_us')->name('about');
Route::view('/web/web-development', 'services.web_development')->name('services.web');
Route::view('/web/agile-method', 'services.agile_method')->name('services.agile');
Route::view('/web/case-study', 'services.case_study')->name('services.case');


Route::view('/app/case-study', 'services.case_study_app')->name('app.case');

Route::view('/app/agile-method', 'services.agile_app_method')->name('app.app_agile');

Route::view('/app/mobile-app', 'services.app_development')->name('services.app');
Route::view('/services/uiux-design', 'services.ui_and_ux')->name('services.uiux');

Route::view('/services/support-maintenance', 'services.support_maintenance')->name('services.support');


Route::view('/testing-services', 'qa_testing')->name('qa_testing');

Route::view('/digital-marketing', 'digital_marketing')->name('marketing');
Route::view('cloud-devops', 'cloud_devops')->name('cloud');

// Blog routes
Route::get('/blogs', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.details');

// Contact routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// 404 Error Page Route
Route::get('/404', function () {
    return view('errors.404');
})->name('404');

// Admin authentication routes (public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// Admin protected routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    
    // Soft delete routes (must come before resource routes)
    Route::get('/blogs/trash', [AdminBlogController::class, 'trash'])->name('blogs.trash');
    Route::patch('/blogs/{id}/restore', [AdminBlogController::class, 'restore'])->name('blogs.restore');
    Route::delete('/blogs/{id}/force-delete', [AdminBlogController::class, 'forceDelete'])->name('blogs.force-delete');
    
    // Image upload route for CKEditor
    Route::post('/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');
    
    // Resource routes (must come after specific routes)
    Route::resource('blogs', AdminBlogController::class);
    
    // Test route for debugging
    Route::post('/test-form', function(Request $request) {
        return response()->json([
            'message' => 'Form submitted successfully',
            'data' => $request->all()
        ]);
    })->name('test.form');
});
