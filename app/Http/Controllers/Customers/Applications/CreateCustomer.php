<?php

namespace App\Http\Controllers\Customers\Applications;
use App\Http\Controllers\Customers\Applications\Customer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CreateCustomer extends Customer
{
    public function create()
    {
        $customer = new $this->model;
        $customer->dni        =  $this->customer['Dni'];
        $customer->names      =  Str::upper($this->customer['Names']);
        $customer->surnames   =  Str::upper($this->customer['Surnames']);
        $customer->address    =  Str::upper($this->customer['Address']) ?? NULL;
        $customer->phone      =  $this->customer['Phone'] ?? NULL;
        $customer->email      =  Str::lower($this->customer['Email']);
        $customer->password   =  bcrypt($this->customer['Dni']);
        $customer->status_id  =  1;

       try {
         if($customer->save()){
           $this->customerStatus = true;
           $this->customer = $customer;

         }else{
           $this->customerStatus = false;
         }
       }catch(Exception $error) {
         Log::info($error);
         $this->customerStatus = false;
       }
    }
}
