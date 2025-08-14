<?php

namespace App\Controllers;
use App\Controllers\Controller;

class IndexController extends Controller
{

    public function index()
    {
        $this->view->values = ['teste'=>'1'];
        return $this->render('index');

    }
}