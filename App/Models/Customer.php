<?php

namespace App\Models;
use App\Models\Model;

class Customer extends Model
{
  
    protected $table = 'customers';
    protected $fillable = ['address_id', 'cpf', 'name'];

}