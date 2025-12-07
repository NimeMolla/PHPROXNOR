<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Config\Config;

// Start session
session_start();

$config = require_once __DIR__ . '/../app/Config/config.php';

$router = new Router();

// Routes
$router->get('/', 'App\Controllers\SubmissionController@index');
$router->get('/signup', 'App\Controllers\AuthController@showSignup');
$router->post('/signup', 'App\Controllers\AuthController@signup');
$router->get('/login', 'App\Controllers\AuthController@showLogin');
$router->post('/login', 'App\Controllers\AuthController@login');
$router->get('/logout', 'App\Controllers\AuthController@logout');

$router->get('/submission/create', 'App\Controllers\SubmissionController@create');
$router->post('/submission/store', 'App\Controllers\SubmissionController@store');
$router->get('/submission/list', 'App\Controllers\SubmissionController@list');

// Basic dispatch
// $router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
// Basic dispatch with base-path handling (works when app is in a subfolder)
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath = rtrim($scriptName, '/'); // e.g. '/PHPROXNOR/public' or ''
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// If app is in a subfolder, strip the base path from the URI
if ($basePath !== '' && $basePath !== '/' && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
    if ($uri === '') {
        $uri = '/';
    }
}

$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);