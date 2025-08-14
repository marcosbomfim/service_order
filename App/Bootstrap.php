<?php
//Essa classe é responsável por separar a logica de gerênciamento de rotas das rotas propriamente dita.
//Aqui esta a logica para chamar os controllers e as views.
namespace App;

abstract class Bootstrap
{
    abstract protected function initRoutes();
    private $routes;
    private $route_default;//pode ser implementado uma rota de fallback

    public function __construct(){ // esse metodo é chamado em todas as requições, sendo responsável por recuperar as rotas e chama-las.
        $this->initRoutes();
        $this->run($this->getUrl());
        
    }
    protected function run(string $current_url)
    {
    
        foreach($this->routes as $key=> $route){ // recupera todas as rotas em um array e chama a rota atual de acordo com $current_url
            
            if($current_url === $route['route']){ // se for a rota da Url
                
                $controller = "App\\Controllers\\".ucfirst($route['controller']); // recupera de forma dinamica o controlador com base no diretorio padrão
            
                $class = new $controller; // estancia a classe controller com base no valor route['controller];
                $method = $route['action']; //recupera o metodo route['action]
                $class->$method();          //executa o metodo correspondente
                return;
            }
        }
        echo '404 not founded'; // rota de fallback
    }
    public function getRoutes() // recupera o array de rotas
    {
        return $this->routes;
    }
    public function setRoutes(Array $routes) // seta o array de rotas
    {
        $this->routes = $routes;
    }
    public function setRouteDefault()
    {
        //setar rota de fallback
    }
    public function getUrl() // recupera o valor da url
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}
