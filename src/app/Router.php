<?php

declare(strict_types=1);

namespace App;

class Router
{
    private array $routes = [];
    public function register(string $route, array $params, string $requestType): self
    {
        $this->routes[$requestType][$route] = $params;
        return $this;
    }
    public function get(string $route, array $params): self
    {
        return $this->register($route, $params, "GET");
    }
    public function post(string $route, array $params)
    {
        return $this->register($route, $params, "POST");
    }

    public function resolve(string $uri)
    {
        $url = explode("?", $uri)[0];
        $requestMethod = $_SERVER["REQUEST_METHOD"];
        [$class, $action] = $this->routes[$requestMethod][$url] ?? null;
        $actionParams = [];

        $this->handleNotFoundRoutes($url, $requestMethod);
        $this->handleNotAllowedActions($class, $action, $requestMethod);


        if (!empty($_SERVER["QUERY_STRING"])) {
            parse_str($_SERVER["QUERY_STRING"], $actionParams);
        }
        echo call_user_func_array([$class, $action], [$actionParams]);

    }

    public function handleNotFoundRoutes(string $url, string $requestMethod): void
    {
        if (!array_key_exists($url, $this->routes[$requestMethod] ?? [])) {
            http_response_code(404);
            echo '404 Not Found';
            exit;
        }
    }

    public function handleNotAllowedActions(string $class, string $action, string $requestMethod)
    {
        if (!method_exists($class, $action)) {
            http_response_code(405);
            echo "Method does not exist";
            exit;
        }
        if (!is_callable([$class, $action])) {
            http_response_code(405);
            echo "Method not allowed";
            exit;
        }
    }
}
