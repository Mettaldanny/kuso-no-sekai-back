<?php

namespace App\Http\Controllers\Customers\Applications;

use App\Http\Controllers\Customers\Applications\Customer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateCustomer extends Customer
{
    public function create()
    {
        $customer = new $this->model;
        $customer->customer_dni        =  $this->customer['Dni'];
        $customer->customer_names      =  Str::upper($this->customer['Names']);
        $customer->customer_surnames   =  Str::upper($this->customer['Surnames']);
        $customer->customer_address    =  Str::upper($this->customer['Address']) ?? NULL;
        $customer->customer_phone      =  $this->customer['Phone'] ?? NULL;

        try{
          
            if($customer->save())
            {
                $this->customer = $customer;
                $this->customerStatus = true;
            }else{
                $this->customerMessage = 'Error de base de datos al crear el cliente.';
            }
        }catch(QueryException $e){
            \Log::info($e);
            $this->customerMessage = DatabaseErrors::handle($e);
        }
    }
}
