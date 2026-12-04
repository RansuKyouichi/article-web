<?php

Route::group([
    'prefix' => 'contact-inbox',
    'as' => 'contact-inbox.',
], function () {

    Route::get('/', [
        'as' => 'index',
        'uses' => 'ContactInboxController@index'
    ]);

    Route::get('/{id}', [
        'as' => 'show',
        'uses' => 'ContactInboxController@show'
    ]);

    Route::post('/{id}/toggle-read', [
        'as' => 'toggle-read',
        'uses' => 'ContactInboxController@toggleRead'
    ]);

    Route::delete('/{id}', [
        'as' => 'destroy',
        'uses' => 'ContactInboxController@destroy'
    ]);

});