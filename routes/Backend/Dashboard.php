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
Route::resource('categories', 'CategoryController');
Route::get('categorie/deactivate/{id}', 'CategoryController@deactivate')->name('category.deactivate');
Route::resource('sessions', 'CategorySessionController');
Route::get('session/deactivate/{id}', 'CategorySessionController@deactivate')->name('session.deactivate');
Route::get('sessions/create/{id}', 'CategorySessionController@create')->name('sessionCreate');
Route::resource('document-listing', 'DocumentListingController');
Route::resource('advertise-images', 'AdvertiseImageController');
Route::resource('learning-centers', 'LearningCenterController');

//property index and delete
Route::get('rent', 'PropertyController@rentIndex')->name('rentIndex');
Route::get('rent/details/{id}', 'PropertyController@rentDetail')->name('rentDetail');
Route::get('rent/delete/{id}', 'PropertyController@destroyRent')->name('destroyRent');

Route::get('sale', 'PropertyController@saleIndex')->name('saleIndex');
Route::get('sale/details/{id}', 'PropertyController@saleDetail')->name('saleDetail');
Route::get('sale/delete/{id}', 'PropertyController@destroySale')->name('destroySale');

Route::get('vacation', 'PropertyController@vacationIndex')->name('vacationIndex');
Route::get('vacation/details/{id}', 'PropertyController@vacationDetail')->name('vacationDetail');
Route::get('vacation/delete/{id}', 'PropertyController@destroyVacation')->name('destroyVacation');