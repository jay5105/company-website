<?php

use Illuminate\Support\Facades\Route;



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

Route::view('/services/digital-marketing', 'services.marketing')->name('services.marketing');
Route::view('/services/cloud-devops', 'services.cloud')->name('services.cloud');
Route::view('/blogs', 'blog')->name('blog');
Route::view('/contact', 'contact_us')->name('contact');