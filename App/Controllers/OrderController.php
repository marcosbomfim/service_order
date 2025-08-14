<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;


class OrderController extends Controller
{
    public function index()
    {
        $order = new Order();
        $orders = [];
        if(isset($_POST['name'])){
            $name = $_POST['name'];
            $orders = $order->join('customers', 'customer_cpf', 'cpf')->join('products', 'product_id', 'id')->where('name', 'LIKE', '%'.$name.'%')->get();
        }
        $this->view->orders = $orders;

        return $this->render('index');

    }
     public function create()
    {
        $customer = new Customer();
        $product = new Product();

        $products = $product->all();
        $customers = $customer->all();

        $this->view->customers = $customers;
        $this->view->products = $products;
        
        return $this->render('create');
    }
    public function store()
    {
        try{
            $order = new Order();
            $order->create(['customer_cpf'=>$_POST['customer_cpf'], 'product_id' => $_POST['product_id']]);

            header('Location: /order?sucesso=1');
        }catch(\Exception $e){
            header('Location: /order?sucesso=0');
        }
    }
}