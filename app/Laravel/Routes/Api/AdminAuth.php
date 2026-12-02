<?php

Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'namespace' => 'Admin',
], function () {

    Route::post('login', [
        'as' => 'login',
        'uses' => 'AuthenticationController@login',
    ]);

    Route::post('logout', [
        'as' => 'logout',
        'uses' => 'AuthenticationController@logout',
    ])->middleware('api.auth:api_admin');

    Route::post('refresh-token', [
        'as' => 'refresh_token',
        'uses' => 'AuthenticationController@refresh_token',
    ])->middleware('api.auth:api_admin');

    Route::post('check-login', [
        'as' => 'check_login',
        'uses' => 'AuthenticationController@check_login',
    ])->middleware('api.auth:api_admin');

});