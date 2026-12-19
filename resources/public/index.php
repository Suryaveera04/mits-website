<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
@error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
@ini_set('display_errors', '0');

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Normalize Subfolder Front-Controller Path
|--------------------------------------------------------------------------
|
| When hosted in a subfolder (e.g. /autonomous) and rewritten into public/
| via .htaccess, SCRIPT_NAME ends with /public/index.php while REQUEST_URI
| does not contain /public/. Normalize SCRIPT_NAME so Symfony/Laravel
| resolves the subfolder baseUrl and routes cleanly instead of 404.
|
*/

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
if (substr($scriptName, -17) === '/public/index.php') {
    $appBase = substr($scriptName, 0, -17);
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    if ($appBase !== '' && strpos($requestUri, $appBase.'/public/') !== 0) {
        $_SERVER['SCRIPT_NAME'] = $appBase.'/index.php';
        $_SERVER['PHP_SELF'] = $appBase.'/index.php';
        if ($requestUri === $appBase || strpos($requestUri, $appBase.'?') === 0) {
            $_SERVER['REQUEST_URI'] = $appBase.'/'.substr($requestUri, strlen($appBase));
        }
    }
}

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
