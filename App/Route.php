<?php
//aqui foi separado a logica de roteamento com a definição das rotas extendo a classe bootstrap

namespace App;
use App\Bootstrap;

class Route extends Bootstrap
{
    private Array $routes;

    public function initRoutes() // cria as rotas com base em um array que contém os parametros necessarios(route, controller, action)
    {
        $routes['home'] = array(
            'route' => '/',
            'controller' => 'indexController',
            'action' => 'index'
        );
        $routes['cliente'] = array(
            'route' => '/cliente',
            'controller' => 'customerController',
            'action' => 'index'
        );
        $routes['cliente/create'] = array(
            'route' => '/cliente/create',
            'controller' => 'customerController',
            'action' => 'create'
        );
        $routes['cliente/show'] = array(
            'route' => '/cliente/show',
            'controller' => 'customerController',
            'action' => 'show'
        );
         $routes['cliente/store'] = array(
            'route' => '/cliente/store',
            'controller' => 'customerController',
            'action' => 'store'
        );
        $routes['produto'] = array(
            'route' => '/produto',
            'controller' => 'productController',
            'action' => 'index'
        );
        $routes['produto/create'] = array(
            'route' => '/produto/create',
            'controller' => 'productController',
            'action' => 'create'
        );
        $routes['produto/store'] = array(
            'route' => '/produto/store',
            'controller' => 'productController',
            'action' => 'store'
        );
        $routes['order'] = array(
            'route' => '/order',
            'controller' => 'orderController',
            'action' => 'index'
        );
        $routes['order/create'] = array(
            'route' => '/order/create',
            'controller' => 'orderController',
            'action' => 'create'
        );
        $routes['order/store'] = array(
            'route' => '/order/store',
            'controller' => 'orderController',
            'action' => 'store'
        );
        $this->setRoutes($routes);
    }
    
}