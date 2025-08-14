<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Customer;
use App\Models\Address;


class CustomerController extends Controller
{
    public function index()
    {
       
        $customer = new Customer();

        if(isset($_GET['customer'])){

            return $this->show();
        }
        $customers = [];
        if(isset($_POST['name'])){
           $name = $_POST['name'];
           $customers = $customer->join('addresses', 'address_id', 'id')->where('name', 'LIKE', '%'.$name.'%')->get();
        }
        $this->view->customers = $customers;

        return $this->render('index');

    }
    public function create()
    {
         return $this->render('create');
    }
    public function store()
    {
          
        header('Location: /cliente?sucesso=true');
        
        $customer = new Customer();
        $address = new Address();
        $customer->beginTransaction();
        try{
            $addressId = $address->create(
                        [
                        'cep'=>$_POST['cep'],
                        'state'=>$_POST['state'], 
                        'city'=>$_POST['city'],
                        'neighborhood'=>$_POST['neighborhood'], 
                        'street'=>$_POST['street'], 
                        'number'=>(int)$_POST['number']
                        ]
            );
            $customer->create(['name'=>$_POST['name'], 'cpf'=>$_POST['cpf'], 'address_id' => $addressId]);
            $customer->commit();
            header('Location: /cliente?sucesso=true');
        }catch(\Exception $e){
            $customer->rollBack();
            echo 'erro ->'.$e->getMessage();
        }
            

        $allCustomers = $customer->customersWithAddress();
        $this->view->customers = $allCustomers;
        return $this->render('index');

        
    }
    public function show()
    {
        
        $customer = new Customer();
        $cpf = $_GET['customer'];
        
        $customer = $customer->join('addresses', 'address_id', 'id')->where('cpf', '=', $cpf)->get();
        $this->view->customer = $customer[0];
        return $this->render('show');
    }
}   