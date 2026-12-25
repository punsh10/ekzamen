<?php
    ob_start();
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/error.log');

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/core/' . $class . '.php',
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once __DIR__ . '/app/helpers/functions.php';

session_start();
ErrorHandler::init();

$router = new Router();

$router->add('GET',  '/',                   'Patient', 'index');
$router->add('GET',  '/patient/list',       'Patient', 'index');
$router->add('GET',  '/patient/create',     'Patient', 'create');
$router->add('POST', '/patient/create',     'Patient', 'store');
$router->add('GET',  '/patient/edit/(\d+)', 'Patient', 'edit');
$router->add('POST', '/patient/edit/(\d+)', 'Patient', 'update');

$router->add('GET',  '/api/patient',        'Api', 'patients');
$router->add('GET',  '/api/patient/(\d+)',  'Api', 'patient');

$router->dispatch($_SERVER['REQUEST_URI']);