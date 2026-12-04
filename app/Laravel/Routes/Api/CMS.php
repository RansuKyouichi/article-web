
<?php

Route::group([
    'prefix' => 'cms',
    'as' => 'cms.',
    'namespace' => 'CMS',
], function () {

    include_once app_path('Laravel/Routes/Api/CMS/Home.php');

    include_once app_path('Laravel/Routes/Api/CMS/About.php');

});
