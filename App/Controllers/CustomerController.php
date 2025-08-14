<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Customer;
use App\Models\Address;


class CustomerController extends Controller
{
    public function index() // carrega a view index
    {
       
        $customer = new Customer();

        if(isset($_GET['customer'])){ //verifica se existe o parâmetro customer(detalhar o cliente)

            return $this->show();
        }

        if(isset($_POST['name'])){ //verifica se existe o parâmetro name(valor do input de pesquisa)
           $name = $_POST['name'];
           //realiza a consulta trazendo todos os cliente junto com seu endereço.
           
           $customers = $customer->join('addresses', 'address_id', 'id')->where('name', 'LIKE', '%'.$name.'%')->get();
           $this->view->customers = $customers;
        }
        

        return $this->render('index');

    }
    public function create() // renderiza a view create para cadastro
    {
        return $this->render('create');
    }
    public function store() // metodo responsável por criar registro
    {
          
        header('Location: /cliente?sucesso=true');
        
        $customer = new Customer();
        $address = new Address();
        $customer->beginTransaction(); // desabilita o 'auto commit' para  
                                        //garantir que operações em mais de uma tabela, seja todas concluida.
                                        //se algo falhar, nenhum registro é criado.
        try{  // tenta incluir os registros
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
            $customer->commit();                      //commita as alterações

            header('Location: /cliente?sucesso=1'); // redireciona para a view index com parametro de successo

        }catch(\Exception $e){ //se falhar

            $customer->rollBack(); //ativa o autocommit
            header('Location: /cliente?sucesso=0');// redireciona para a view index com parametro de erro

        }
            
    }
    public function show() //detalha o cliente
    {
        $customer = new Customer();
        $cpf = $_GET['customer'];
        
        $customer = $customer->join('addresses', 'address_id', 'id')->where('cpf', '=', $cpf)->get();
        $this->view->customer = $customer[0]; //atribui os dados recuperados a propriedade view->costumer, 
                                              // objeto compartilha o contexto da view
        return $this->render('show');
    }
}   