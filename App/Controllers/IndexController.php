<?php

namespace App\Controllers;
use App\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class IndexController extends Controller
{

    public function index()
    {
        $customer = new Customer();
        $product = new Product();
        $order = new Order();

        $countC = count($customer->all());
        $countP = count($product->all());
        $countO = count($order->all());



        $this->view->values = ['countC'=>$countC , 'countP'=>$countP, 'countO'=>$countO];
        return $this->render('index');

    }
}