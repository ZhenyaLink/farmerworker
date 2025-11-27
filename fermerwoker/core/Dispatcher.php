<?php
namespace Core;

class Dispatcher
{
    public function getPage(Track $track)
    {
        $controllerName = 'Project\\Controllers\\' . ucfirst($track->controller) . 'Controller';
        $action = $track->action;

        if (!class_exists($controllerName)) {
            throw new \Exception("Controller $controllerName not found");
        }

        $controller = new $controllerName();
        $params = $track->params;

        if (!method_exists($controller, $action)) {
            throw new \Exception("Action $action not found in controller $controllerName");
        }

        return $controller->$action(...array_values($params));
    }
}