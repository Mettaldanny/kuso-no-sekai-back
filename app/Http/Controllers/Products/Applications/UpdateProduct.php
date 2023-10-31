<?php

namespace App\Http\Controllers\Products\Applications;
use App\Http\Controllers\Products\Applications\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateProduct extends Product
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('product_id', $id);

      try {
          if($this->sql->update($this->product)){
              $this->productStatus = true;
          }else{
              $this->productStatus = false;
          }
      }catch(QueryException $e) {
        $this->productStatus = false;
        $this->productMessage = DatabaseErrors::handle($e);
        Log::info($this->productMessage);
      }
    }
}
