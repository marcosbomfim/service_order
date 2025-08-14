<?php

namespace App\Controllers;
use App\Models\Product;
use App\Models\StatusProduct;

class ProductController extends Controller
{
    public function index()
    {
        $product = new Product();

        $products = [];
        if(isset($_POST['name'])){

           $name = $_POST['name'];

           $products = $product->selectAttributes(
            ['products.id as product_id', 'products.product_description', 'statusses.id','statusses.name_status', 'status_id'])
            ->join('statusses', 'status_id', 'id')
           ->where('product_description', 'LIKE', '%'.$name.'%')
           ->orderBy(['products.id'], 'DESC')
           ->get();
        }
        $this->view->products = $products;

        return $this->render('index');
    }

     public function create()
    {
        $statusProduct = new StatusProduct();
        $statusess = $statusProduct->all();
        $this->view->statusess = $statusess;
        return $this->render('create');
    }
    public function store()
    {
        try{
            $product = new Product();
            $product->create($_POST);
            header('Location: /produto?sucesso=1');
        }catch(\Exception $e){
            header('Location: /produto?sucesso=0');
        }
        // echo'<pre>';
        // print_r($_POST); 
        // echo'</pre>';

    }
  
  
}