<?php

namespace App\Models;
use App\Models\Model;

class StatusProduct extends Model
{
  
    protected $table = 'statusses';
    protected $fillable = ['name_status', 'desciption'];
   
}