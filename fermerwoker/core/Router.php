<?php
namespace Core;

class Router
{
    public function getTrack(array $routes, string $uri): Track
    {
        foreach ($routes as $route) {
            $pattern = preg_quote($route->path, '/');
            $pattern = preg_replace('/\\\:\w+/', '([^\/]+)', $pattern);
            $pattern = '/^' . $pattern . '$/';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // убираем всё совпадение, оставляем только параметры

                $paramNames = [];
                preg_match_all('/:(\w+)/', $route->path, $paramNames);
                $paramNames = $paramNames[1];

                $params = [];
                foreach ($paramNames as $index => $name) {
                    if (isset($matches[$index])) {
                        $params[$name] = $matches[$index];
                    }
                }

                return new Track($route->controller, $route->action, $params);
            }
        }

        // Если маршрут не найден – можно бросить исключение или вернуть 404
        throw new \Exception("Route not found for URI: $uri");
    }
}