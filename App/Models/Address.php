<?php

namespace App\Models;
use App\Models\Model;

class Address extends Model
{
  
    protected $table = 'addresses';
    protected $fillable = ['cep', 'state', 'city', 'neighborhood', 'street', 'number'];
}