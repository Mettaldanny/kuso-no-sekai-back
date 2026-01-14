<?php

namespace App\Http\Controllers\Supplies\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Supplies\Applications\Supply;

class UpdateSupply extends Supply
{
    public function update($id)
    {
        $this->initConsult();
        $this->sql->where('supply_id', $id);

        try{
            if($this->sql->update($this->supply))
            {
                $this->supplyStatus = true;
            }else{
                $this->supplyMessage = "No existen cambios para actualizar el suministro.";
            }
        }catch(QueryException $error){

            $this->supplyMessage = DatabaseErrors::handle($error);
            \Log::info($this->supplyMessage);
        }
    }
}
