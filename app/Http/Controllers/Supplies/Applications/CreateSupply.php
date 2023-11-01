<?php

namespace App\Http\Controllers\Supplies\Applications;
use App\Http\Controllers\Supplies\Applications\Supply;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;


class CreateSupply extends Supply
{
    public function create()
    {
        $supply = new $this->model;
        $supply->supply_name        = Str::upper($this->supply['Name']);
        $supply->supply_code        = Str::upper($this->supply['Code']);
        $supply->supply_quantity    = $this->supply['Quantity'];
        $supply->supply_unit_price  = $this->supply['Unit_Price'];
        $supply->status_id          = 1;

        try {
          if($supply->save()){
            $this->supplyStatus = true;
            $this->supply = $supply;

          }else{
            $this->supplyStatus = false;
          }
        }catch(QueryException $error) {
          
          $this->supplyMessage = DatabaseErrors::handle($error);
          Log::info($this->supplyMessage);
          $this->supplyStatus = false;
        }
    }
}
