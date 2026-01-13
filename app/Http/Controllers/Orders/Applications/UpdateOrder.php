<?php

namespace App\Http\Controllers\Orders\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Orders\Applications\Order;

class UpdateOrder extends Order
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('order_id', $id);

      try {
            if($this->sql->update($this->order))
            {
                $this->orderStatus = true;
            }else{
                $this->orderMessage = 'No existen información para actualizar en la órden.';
            }
      }catch(QueryException $error){
            $this->orderMessage = DatabaseErrors::handle($error);
            \Log::info($error);
      }
    }
}
