<?php

/**
 * Laravel - A PHP Framework for Web Art
 *
 * @author Taylor Otwell <taylor@laravel.com>
 */

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is In Maintenance Mode
|--------------------------------------------------------------------------
*/
if (file_exists($maintenance = storage_path('framework/maintenance.php'))) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Composer Autoloader
|--------------------------------------------------------------------------
*/
require __DIR__.'/../../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Bootstrap The Application
|--------------------------------------------------------------------------
*/
$app = require __DIR__.'/../../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Handle The Incoming Request
|--------------------------------------------------------------------------
*/
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();

$response = $kernel->handle(
    $request,
    Illuminate\Contracts\Http\Kernel::CLASSIC_EXCEPTION
);

$response->send();

$kernel->terminate($request, $response);