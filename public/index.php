<?php

//Todas as requições passaram por esse aqui, dessa forma o composer poderá realizar o autoload de todas as classes.

require_once "../vendor/autoload.php";

$route = new \App\Route(); //tudo será carregado nesse contexto

//Obs: Iniciar o servidor do php dentro desse diretório
//estando na raiz do projeto executar os comandos: 
// cd public
// php -S localhost:8080


//caso utlize apache para rodar, configurar .htaccess