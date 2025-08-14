<?php

namespace App\Controllers;

abstract class Controller
{
    protected $view;

    public function __construct()
    {
        $this->view = new \stdClass();
    }

    protected function content()
    {
        $viewDir = $this->recoveryDir();
        $page = $this->view->page;
        require_once "../App/Views/$viewDir/$page.phtml";
   
    }
    public function render($view, $layout = 'app')
    {
        if(file_exists("../App/Views/layouts/$layout.phtml")){
            $this->view->page = $view;
            $this->view->dir = $this->recoveryDir();
            require_once("../App/Views/layouts/$layout.phtml");
        }
    }
    private function recoveryDir(): string
    {
        $className = get_class($this);
        $controllerName = strtolower(str_replace('Controller', '', str_replace('App\\Controllers\\', '', $className)));
        return $controllerName;
    }
}