
<?php

Route::group([
    'prefix' => 'home',
    'as' => 'home.',
], function () {

    Route::post('/', [
        'as' => 'index',
        'uses' => 'HomeController@index'
    ]);

    Route::post('create', [
        'as' => 'create',
        'uses' => 'HomeController@store'
    ]);

    Route::post('info/{id?}', [
        'as' => 'info',
        'uses' => 'HomeController@show'
    ]);

    Route::post('edit/{id?}', [
        'as' => 'edit',
        'uses' => 'HomeController@update'
    ]);

    Route::post('delete/{id?}', [
        'as' => 'delete',
        'uses' => 'HomeController@destroy'
    ]);

    Route::post('deleted', [
        'as' => 'deleted',
        'uses' => 'HomeController@deleted'
    ]);

    Route::post('restore/{id?}', [
        'as' => 'restore',
        'uses' => 'HomeController@restore'
    ]);

});
