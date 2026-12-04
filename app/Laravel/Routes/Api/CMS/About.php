<?php

Route::group([
    'prefix' => 'about',
    'as' => 'about.',
], function () {

    Route::post('/', [
        'as' => 'index',
        'uses' => 'AboutController@index'
    ]);

    Route::post('create', [
        'as' => 'create',
        'uses' => 'AboutController@store'
    ]);

    Route::post('info/{id?}', [
        'as' => 'info',
        'uses' => 'AboutController@show'
    ]);

    Route::post('edit/{id?}', [
        'as' => 'edit',
        'uses' => 'AboutController@update'
    ]);

    Route::post('delete/{id?}', [
        'as' => 'delete',
        'uses' => 'AboutController@destroy'
    ]);

    Route::post('deleted', [
        'as' => 'deleted',
        'uses' => 'AboutController@deleted'
    ]);

    Route::post('restore/{id?}', [
        'as' => 'restore',
        'uses' => 'AboutController@restore'
    ]);

});