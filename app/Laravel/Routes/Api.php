<?php

use Illuminate\Support\Facades\Route;
$namespace = "App\Laravel\Controllers\Api";

Route::group(['as' => "api.",
    'namespace' => $namespace,
    'middleware' => ["api"]
],function() {
    Route::get('/','SettingController@health')->name('health');

    include_once app_path('Laravel/Routes/Api/Auth.php');

    include_once app_path('Laravel/Routes/Api/AdminAuth.php');

    Route::group([
        'prefix' => "admin",
        'as' => 'admin.',
        'namespace' => 'Admin',
        'middleware' => ['api.auth:api_admin'],
    ], function () {
        include_once app_path('Laravel/Routes/Api/Admin.php');

        include_once app_path('Laravel/Routes/Api/Users.php');

        include_once app_path('Laravel/Routes/Api/CMS.php');
    });

    Route::group(['middleware' => "api.auth"],function(){
        Route::group(['prefix' => "profile",'as' => 'profile.'],function(){
            Route::post('info','ProfileController@show')->name('info');
        });

        include_once app_path('Laravel/Routes/Api/Articles.php');
    });

});
