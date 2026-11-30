<?php

class Router
{
    protected array $routes = [];

    public function addRoute(string $regex, callable $handler): void
    {
        $this->routes[$regex] = $handler;
    }

    public function createRoute(string $uri): string
    {
        return explode('?', $uri, 2)[0] ?: '/';
    }

    public function handle(string $url): void
    {
        foreach ($this->routes as $regex => $handler) {
            if (preg_match($regex, $url, $matches)) {
                $handler($matches);
                return;
            }
        }
        require dirname(__DIR__) . '/_pages/404.php';
    }
}
