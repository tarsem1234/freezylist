<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
Route::middleware('auth')->group(function() {
    Route::get('learning-center', 'LearningCenterController@index')->name('learning.center');
    Route::get('learning-center/learning_topic/{id}', 'LearningCenterController@learningTopic')->name('learning.topic');
    Route::get('learning-center/learning_session/{id}', 'LearningCenterController@learningSession')->name('learning.session');
    Route::post('learning-center/learning_session/submit_answer', 'LearningCenterController@submitAnswer')->name('submit.answer');
});

Route::match(['get', 'post'], 'xmlfeed', "XmlFeedController@index")->name('xmlfeed');
