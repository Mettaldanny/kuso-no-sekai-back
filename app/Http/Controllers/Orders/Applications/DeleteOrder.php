<?php

namespace App\Http\Controllers\Orders\Applications;

use App\Http\Controllers\Orders\Applications\Order;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class DeleteOrder extends Order
{
    public function delete($id)
    {
      $this->initConsult();
      $this->sql->where('order_id', $id);

      try {
            if($this->sql->delete($this->order))
            {
                $this->orderStatus = true;
            }else{
                $this->orderMessage = 'Error en la base de datos al eliminar la órden.';
            }
      }catch(QueryException $error){
            $this->orderMessage = DatabaseErrors::handle($error);
            \Log::info($error);
      }
    }
}
