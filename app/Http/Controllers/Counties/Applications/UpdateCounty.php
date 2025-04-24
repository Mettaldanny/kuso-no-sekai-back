<?php

namespace App\Http\Controllers\Counties\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Counties\Applications\County;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateCounty extends County
{
    public function update($id)
    {
        $this->initConsult(['county_id']);
        $this->sql->where('county_id', $id);
        
        try{
            if ($this->sql->update($this->county))
            {
                $this->countyStatus = true;
            }else{
                $this->countyMessage = 'No hay información que actualizar del cantón.';
            }
        }catch(QueryException $e){

            $this->CountyMessage = DatabaseErrors::handle($e);
            Log::info('Error al actualizar el cantón: ' . $this->CountyMessage);
        }
    }
}