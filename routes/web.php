<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use Illuminate\Http\Request;


// Home page with SEO
Route::get('/', function () {
    SeoController::shareSeoData('home');
    return view('home');
})->name('home');

// About page with SEO
Route::get('/about', function () {
    SeoController::shareSeoData('about');
    return view('about_us');
})->name('about');

// Web Development services with SEO
Route::get('/web/web-development', function () {
    SeoController::shareSeoData('services.web');
    return view('services.web_development');
})->name('services.web');

Route::get('/web/agile-method', function () {
    SeoController::shareSeoData('services.agile');
    return view('services.agile_method');
})->name('services.agile');

Route::get('/web/case-study', function () {
    SeoController::shareSeoData('services.case');
    return view('services.case_study');
})->name('services.case');

// Mobile App services with SEO
Route::get('/app/case-study', function () {
    SeoController::shareSeoData('app.case');
    return view('services.case_study_app');
})->name('app.case');

Route::get('/app/agile-method', function () {
    SeoController::shareSeoData('app.app_agile');
    return view('services.agile_app_method');
})->name('app.app_agile');

Route::get('/app/mobile-app', function () {
    SeoController::shareSeoData('services.app');
    return view('services.app_development');
})->name('services.app');

// UI/UX Design services with SEO
Route::get('/services/uiux-design', function () {
    SeoController::shareSeoData('services.uiux');
    return view('services.ui_and_ux');
})->name('services.uiux');

// Support & Maintenance services with SEO
Route::get('/services/support-maintenance', function () {
    SeoController::shareSeoData('services.support');
    return view('services.support_maintenance');
})->name('services.support');

// QA Testing services with SEO
Route::get('/testing-services', function () {
    SeoController::shareSeoData('qa_testing');
    return view('qa_testing');
})->name('qa_testing');

// Digital Marketing services with SEO
Route::get('/digital-marketing', function () {
    SeoController::shareSeoData('marketing');
    return view('digital_marketing');
})->name('marketing');

// Cloud & DevOps services with SEO
Route::get('/cloud-devops', function () {
    SeoController::shareSeoData('cloud');
    return view('cloud_devops');
})->name('cloud');

// Blog routes with SEO
Route::get('/blogs', function () {
    SeoController::shareSeoData('blog');
    return app(BlogController::class)->index();
})->name('blog');

Route::get('/blog/{slug}', function ($slug) {
    $blogController = app(BlogController::class);
    $blog = $blogController->getBlogBySlug($slug);
    
    if (!$blog) {
        abort(404);
    }
    
    SeoController::shareSeoData('blog.details', ['blog' => $blog]);
    return $blogController->show($slug);
})->name('blog.details');

// Contact routes with SEO
Route::get('/contact', function () {
    SeoController::shareSeoData('contact');
    return app(ContactController::class)->index();
})->name('contact');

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
