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
//property creation
Route::get('rent', 'PropertyController@rentIndex')->name('rentIndex');
Route::get('rent/edit', 'PropertyController@rentEdit')->name('rentEdit');
Route::post('rent/store', 'PropertyController@propertyStore')->name('rentStore');
Route::get('rent/delete/{id}', 'PropertyController@destroyRent')->name('destroyRent');

Route::get('sale', 'PropertyController@saleIndex')->name('saleIndex');
Route::get('sale/edit', 'PropertyController@saleEdit')->name('saleEdit');
Route::post('sale/store', 'PropertyController@propertyStore')->name('saleStore');
Route::get('sale/delete/{id}', 'PropertyController@destroySale')->name('destroySale');

Route::get('vacation', 'PropertyController@vacationIndex')->name('vacationIndex');
Route::get('vacation/edit', 'PropertyController@vacationEdit')->name('vacationEdit');
Route::post('vacation/store', 'PropertyController@propertyStore')->name('vacationStore');
Route::get('vacation/delete/{id}', 'PropertyController@destroyVacation')->name('destroyVacation');