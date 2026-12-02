<?php

Route::group([
    'prefix' => 'users',
    'as' => 'user.',
], function () {

    Route::post('/', [
        'as' => 'index',
        'uses' => 'UserController@index'
    ]);

    Route::post('info/{id?}', [
        'as' => 'info',
        'uses' => 'UserController@show'
    ]);

    Route::post('create', [
        'as' => 'create',
        'uses' => 'UserController@store'
    ]);

    Route::post('edit/{id?}', [
        'as' => 'edit',
        'uses' => 'UserController@update'
    ]);

    Route::post('delete/{id?}', [
        'as' => 'delete',
        'uses' => 'UserController@destroy'
    ]);

    Route::post('deleted', [
        'as' => 'deleted',
        'uses' => 'UserController@deleted'
    ]);

    Route::post('restore/{id?}', [
        'as' => 'restore',
        'uses' => 'UserController@restore'
    ]);

});