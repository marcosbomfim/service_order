<?php

namespace App\Models;
use App\Models\Model;

class Customer extends Model // herda todos os metodos de manipulação do banco de dados;
{
  
    protected $table = 'customers'; // nome da tabela a ser manipulada
    protected $fillable = ['address_id', 'cpf', 'name']; //nome das colunas da tabela no banco de dados

    //pode ser criado metodos para consultas especicas.
}