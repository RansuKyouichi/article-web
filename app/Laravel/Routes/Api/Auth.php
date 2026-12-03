<?php

    Route::group(['prefix' => "user",'as' => 'user.', 'namespace' => 'User',],function(){
        // Route::post('register','AuthenticationController@register')->name('register');
        Route::post('login','AuthenticationController@login')->name('login');
        Route::post('logout','AuthenticationController@logout')->name('logout')->middleware(["api.auth"]);
        Route::post('refresh-token','AuthenticationController@refresh_token')->name('refresh_token')->middleware(["api.auth"]);
        Route::post('check-login','AuthenticationController@check_login')->name('check_login')->middleware(["api.auth"]);
    });