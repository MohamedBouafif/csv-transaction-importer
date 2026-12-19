<?php

require_once __DIR__ . "/../vendor/autoload.php";

$router = new App\Router();
$router->get(route: "/customer", params: [App\Controllers\CustomerController::class, "getForm"])
    ->post(route: "/customer", params: [App\Controllers\CustomerController::class, "transactions"]);

$router->resolve(uri: $_SERVER["REQUEST_URI"]);
