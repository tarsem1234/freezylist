<?php

/**
 * All route names are prefixed with 'admin.'.
 */
Route::get('dashboard', 'DashboardController@index')->name('dashboard');

Route::resource('blogs', 'BlogController');
Route::resource('forums', 'ForumController');

Route::resource('industries', 'IndustryController');
Route::resource('services', 'ServiceController');
Route::resource('pages', 'PageController');
Route::resource('document-listing', 'DocumentListingController');
