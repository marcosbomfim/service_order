<?php

namespace App\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        return $this->render('index');
    }

     public function create()
    {
        return $this->render('create');
    }
}