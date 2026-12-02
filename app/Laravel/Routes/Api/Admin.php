<?php

Route::post('/list', [
    'as' => 'index',
    'uses' => 'AdminController@index'
]);

Route::post('info/{id?}', [
    'as' => 'info',
    'uses' => 'AdminController@show'
]);

Route::post('create', [
    'as' => 'create',
    'uses' => 'AdminController@store'
]);

Route::post('edit/{id?}', [
    'as' => 'edit',
    'uses' => 'AdminController@update'
]);

Route::post('delete/{id?}', [
    'as' => 'delete',
    'uses' => 'AdminController@destroy'
]);

Route::post('deleted', [
    'as' => 'deleted',
    'uses' => 'AdminController@deleted'
]);

Route::post('restore/{id?}', [
    'as' => 'restore',
    'uses' => 'AdminController@restore'
]);