<?php
namespace Core;

error_reporting(E_ALL);
ini_set('display_errors', 'on');

require_once $_SERVER['DOCUMENT_ROOT'] . '/project/config/connection.php';

spl_autoload_register(function ($class) {
    $path = str_replace('\\', '/', $class) . '.php';
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $path;
    if (file_exists($fullPath)) {
        require_once $fullPath;
    }
});

$routes = require $_SERVER['DOCUMENT_ROOT'] . '/project/config/routes.php';

$track = (new Router())->getTrack($routes, $_SERVER['REQUEST_URI']);
$page = (new Dispatcher())->getPage($track);
echo (new View())->render($page);