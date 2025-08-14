<?php
// Aqui foi separado a logica de renderizar as viwes de forma dinamica(requisito não funcional)
//  da logica de regra de negocios(requisito funcional).
//Dessa forma o contoller que herdar essa classe, estara pronto para implementar a logica.
namespace App\Controllers;

abstract class Controller
{
    protected $view;

    public function __construct()
    {
        $this->view = new \stdClass(); //objeto StdClass, com esse obj será possivel passar valores dos controladores para as views
    }

    protected function content() //Metodo responsável por carregar as views dinamicamente
    {
        $viewDir = $this->recoveryDir();
        $page = $this->view->page;
        require_once "../App/Views/$viewDir/$page.phtml"; 
   
    }
    public function render($view, $layout = 'app') //Metodo responsável por carregar os layouts dinamicamente
    {
        if(file_exists("../App/Views/layouts/$layout.phtml")){
            $this->view->page = $view;
            $this->view->dir = $this->recoveryDir();
            require_once("../App/Views/layouts/$layout.phtml");
        }
    }
    private function recoveryDir(): string //recupera o nome na classe atual
    {
        $className = get_class($this);
        $controllerName = strtolower(str_replace('Controller', '', str_replace('App\\Controllers\\', '', $className)));
        return $controllerName;
    }
}