<?php

namespace App;

abstract class Bootstrap
{
    abstract protected function initRoutes();
    private $routes;
    private $route_default;

    public function __construct(){
        $this->initRoutes();
        $this->run($this->getUrl());
        
    }
    protected function run(string $current_url)
    {
    
        foreach($this->routes as $key=> $route){
            // echo $route['route'];
            // echo '<br>';
            if($current_url === $route['route']){
                
                $controller = "App\\Controllers\\".ucfirst($route['controller']);
            
                $class = new $controller;
                $method = $route['action'];
                $class->$method();
                return;
            }
        }
        echo '404 not founded';
    }
    public function getRoutes()
    {
        return $this->routes;
    }
    public function setRoutes(Array $routes)
    {
        $this->routes = $routes;
    }
    public function setRouteDefault()
    {
        
    }
    public function getUrl()
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}
