<?php

namespace App\Models;
use App\Models\Model;

class Product extends Model
{
  
    protected $table = 'products';
    protected $fillable = ['product_description', 'status_id'];

   
}