<?php

class Router {
    protected $routes = [];

    /**
     * Add a new route
     *
     * @param string $method
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function registerRoute($method, $uri, $controller) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
    }

    public function get($uri, $controller) {
        $this->registerRoute('GET', $uri, $controller);
    }

    public function post($uri, $controller) {
        $this->registerRoute('POST', $uri, $controller);
    }

    public function put($uri, $controller) {
        $this->registerRoute('PUT', $uri, $controller);
    }

    public function delete($uri, $controller) {
        $this->registerRoute('DELETE', $uri, $controller);
    }

    /**
     * Route the request
     * 
     * @param string $uri
     * @param string $method
     * @return void
     */
    public function route($uri, $method) {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
                require basePath($route['controller']);
                return;
            }
        }

        $this->error(404);
    }

    /**
     * Load error page
     */
    public function error($httpCode = 404) {
        http_response_code($httpCode);
        loadView("error/{$httpCode}");
        exit;
    }
}