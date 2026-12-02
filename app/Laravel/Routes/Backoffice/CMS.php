
<?php

Route::group([
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {

    Route::get('home', [
        'as' => 'home',
        'uses' => 'CMS\HomeController@index'
    ]);

    Route::post('home', [
        'as' => 'store',
        'uses' => 'CMS\HomeController@store'
    ]);

    Route::get('about', [
        'as' => 'about',
        'uses' => 'CMS\AboutController@index'
    ]);

    Route::post('about', [
        'as' => 'store',
        'uses' => 'CMS\AboutController@store'
    ]);


    Route::get('articles', [
        'as' => 'articles',
        'uses' => 'CMS\ArticlesController@index'
    ]);

    Route::post('articles/{id}/toggle-active', [
        'as' => 'articles.toggle-active',
        'uses' => 'CMS\ArticlesController@toggleActive'
    ]);

    Route::post('articles/{id}/toggle-featured', [
        'as' => 'articles.toggle-featured',
        'uses' => 'CMS\ArticlesController@toggleFeatured'
    ]);

    Route::post('articles/{id}/toggle-editor-pick', [
        'as' => 'articles.toggle-editor-pick',
        'uses' => 'CMS\ArticlesController@toggleEditorPick'
    ]);

    Route::get('contact', [
        'as' => 'contact',
        'uses' => 'CMS\ContactController@index'
    ]);

    Route::post('contact', [
        'as' => 'contact.store',
        'uses' => 'CMS\ContactController@store'
    ]);

});
