<?php

namespace App\Models;
use App\Models\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['customer_cpf', 'product_id'];

}