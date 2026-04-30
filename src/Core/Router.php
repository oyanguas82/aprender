<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Throwable;

final class Router
{
    /** @var array<string, array<string, array{0: string, 1: string}>> */
    private array $routes = [];

    public function get(string $route, string $controller, string $action): void
    {
        $this->add('GET', $route, $controller, $action);
    }

    public function post(string $route, string $controller, string $action): void
    {
        $this->add('POST', $route, $controller, $action);
    }

    public function dispatch(string $method, string $route, Container $container): string
    {
        $normalizedRoute = $this->normalizeRoute($route);
        $normalizedMethod = strtoupper($method);

        if (! isset($this->routes[$normalizedMethod][$normalizedRoute])) {
            http_response_code(404);

            return 'Ruta no encontrada.';
        }

        [$controllerClass, $action] = $this->routes[$normalizedMethod][$normalizedRoute];
        $controller = $container->get($controllerClass);

        if (! method_exists($controller, $action)) {
            throw new RuntimeException("Action {$action} was not found.");
        }

        try {
            return (string) $controller->{$action}();
        } catch (Throwable $exception) {
            http_response_code(500);

            return 'Error interno: ' . $exception->getMessage();
        }
    }

    private function add(string $method, string $route, string $controller, string $action): void
    {
        $this->routes[strtoupper($method)][$this->normalizeRoute($route)] = [$controller, $action];
    }

    private function normalizeRoute(string $route): string
    {
        $route = trim($route);

        if ($route === '' || $route === '/') {
            return '/';
        }

        return trim($route, '/');
    }
}
