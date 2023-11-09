<?php

namespace App\Http\Controllers\Customers\Applications;
use App\Http\Controllers\Customers\Applications\Customer;
use Illuminate\Support\Facades\Log;

class UpdateCustomer extends Customer
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('customer_id', $id);

      try {
          if($this->sql->update($this->customer)){
              $this->customerStatus = true;
          }else{
              $this->customerStatus = false;
          }
      }catch(Exception $error){
          Log::info($error);
          $this->customerStatus = false;
      }
    }
}
