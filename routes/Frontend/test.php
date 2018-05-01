<?php
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

Route::get('test/User/Create', 'TestController@testUserCreate');
Route::post('test/User/store', 'TestController@testUserstore')->name('testUserCreate');