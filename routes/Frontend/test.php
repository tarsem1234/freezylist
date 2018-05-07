<?php
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

Route::get('test/user/create', 'TestController@testUserCreate');
Route::get('test/business/create', 'TestController@testBusinessCreate')->name('businessCreate');
Route::post('business/services', 'TestController@testBusinessServices')->name('businessServices');
Route::post('test/user/store', 'TestController@testUserstore')->name('testUserCreate');


Route::get('rent/create', 'PropertyController@rentCreate')->name('rentCreate');
Route::post('rent/store', 'PropertyController@propertyStore')->name('rentStore');
Route::get('sale/create', 'PropertyController@saleCreate')->name('saleCreate');
Route::post('sale/store', 'PropertyController@propertyStore')->name('saleStore');

Route::get('vacation/create', 'PropertyController@vacationCreate')->name('vacationCreate');
Route::post('vacation/store', 'PropertyController@propertyStore')->name('vacationStore');