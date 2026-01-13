<?php

namespace App\Http\Controllers\Customers\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Customers\Applications\Customer;

class UpdateCustomer extends Customer
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('customer_id', $id);

      try {
            if($this->sql->update($this->customer))
            {
                $this->customerStatus = true;
            }else{
                $this->customerMessage = 'No hay información que actualizar del cliente.';
            }
      }catch(QueryException $error){
            \Log::info($error);
            $this->customerMessage = DatabaseErrors::handle($error);
      }
    }
}
