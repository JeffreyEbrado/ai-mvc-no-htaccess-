<?php

require_once __DIR__ . '/Controller/MainController.php';

$routes = [
    '/' => 'index.php',
    '/home' => 'view/home.php',
    '/about' => 'view/about.php',
    '/register' => 'view/register.php',
];

// Get the current URI path, removing query string parameters.
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Check if the requested URI exists in our routes.
if (array_key_exists($uri, $routes)) {
    require $routes[$uri]; // Include the corresponding controller file.
} else {
    // Handle 404 Not Found if no route matches.
    http_response_code(404);
    require 'views/404.php'; // Display a 404 error page.
    exit();
}