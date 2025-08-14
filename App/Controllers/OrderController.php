<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Customer;
use App\Models\Address;


class OrderController extends Controller
{
    public function index()
    {
        // $address = new Address();
        // $customer = new Customer();

        // if(isset($_GET['order'])){

        //     return $this->render('show');
        // }
        
      
        //                         $this->view->customers = [];
        return $this->render('index');

    }
     public function create()
    {
         return $this->render('create');
    }
}