<?php
namespace App\Core;

class Router {
    public function __construct(protected array $routes = [
        'POST' => [],
        'GET' => []
    ]) {
        
    }

    public function loadRoutes(array $routes) {
        $this->routes = $routes;
    }

    public function getRotes() {
        return $this->routes;
    }

    public function dispatch() {
        $url = $_SERVER['REQUEST_URI'] ?? $_SERVER['REDIRECT_URL'];
        $segment = trim(parse_url($url, PHP_URL_PATH), '/');
        $segment = $segment === '' ? '/' : $segment;

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $urls = $this->routes[$method] ?? [];

        if(array_key_exists($segment, $urls)) {
            return $urls[$segment];
        } else {
            $ret = $this->matchRoute($urls, $segment);
            if($ret) {
                return $ret;
            } else {
                throw new \Exception("Route not found for $method $segment");
            }
        }      
    }

    public function matchRoute($urls, $segment) {
        $ret = [];
        foreach($urls as $seg => $classArr) {
            //matchare posts/:id con l'id nell'url
            $seg = preg_quote($seg);
            $pattern = preg_replace('/\\\:[a-zA-Z0-9\-\_]+/', '([a-zA-Z0-9\-\_]+)', $seg);
            $matches = [];
            if (preg_match('@^' . $pattern . '$@', $segment, $matches)) {
                array_shift($matches);
                $classArr[] = $matches;
                $ret = $classArr;
                
                break;
            }
        }
        return $ret;
    }

}