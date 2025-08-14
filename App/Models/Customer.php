<?php

namespace App\Models;
use App\Models\Model;

class Customer extends Model
{
  
    protected $table = 'customers';
    protected $fillable = ['address_id', 'cpf', 'name'];

    public function customersWithAddress()
    {
        $query = "SELECT cpf, name, state, city FROM customers JOIN addresses on customers.address_id = addresses.id";

        return $this->conn->query($query)->fetchAll(\PDO::FETCH_ASSOC);

    }
}