
<?php

Route::group([
    'prefix' => 'profile',
    'as' => 'profile.',
], function () {

    Route::get('/', [
        'as' => 'details',
        'uses' => 'ProfileController@details'
    ]);

    Route::get('edit', [
        'as' => 'edit',
        'uses' => 'ProfileController@edit'
    ]);

    Route::put('edit', [
        'as' => 'update',
        'uses' => 'ProfileController@update'
    ]);

    Route::get('change-password', [
        'as' => 'change_password',
        'uses' => 'ProfileController@change_password'
    ]);

    Route::put('password', [
        'as' => 'password.update',
        'uses' => 'ProfileController@update_password'
    ]);

});
