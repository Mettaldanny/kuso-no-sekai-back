<?php

namespace App\Http\Controllers\Supplies\Applications;

use App\Http\Controllers\Supplies\Applications\Supplier;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateSupply extends Supplier
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('supply_id', $id);

      try {
          if($this->sql->update($this->supply)){
              $this->supplyStatus = true;
          }else{
              $this->supplyStatus = false;
          }
      }catch(QueryException $error){

        $this->supplyMessage = DatabaseErrors::handle($error);
        Log::info($this->supplyMessage);
        $this->supplyStatus = false;
      }
    }
}
