<?php

require_once __DIR__ . "/../vendor/autoload.php";


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeload();


$router = new App\Router();
$router->get(route: "/customer", params: [App\Controllers\CustomerController::class, "getForm"])
    ->post(route: "/customer", params: [App\Controllers\CustomerController::class, "transactions"]);


$PDO = App\DB::run();

$router->resolve(uri: $_SERVER["REQUEST_URI"]);
