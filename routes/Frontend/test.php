<?php
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

Route::get('test/user/create', 'TestController@testUserCreate');
Route::get('test/business/create', 'TestController@testBusinessCreate');
Route::post('test/user/store', 'TestController@testUserstore')->name('testUserCreate');