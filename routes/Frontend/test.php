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


Route::get('rent/create', 'RentController@rentCreate')->name('rentCreate');
Route::post('rent/store', 'RentController@rentStore')->name('rentStore');