<?php

namespace App\Http\Controllers\Counties\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Counties\Applications\County;

class DeleteCounty extends County
{
    public function delete($id)
    {
        $this->initConsult(['county_id']);
        $this->sql->where('county_id', $id);
        
        try{
            if ($this->sql->delete($this->county))
            {
                $this->countyStatus = true;
            }else{
                $this->countyMessage = 'No existe el cantón.';
            }
        }catch(QueryException $e){

            $this->CountyMessage = DatabaseErrors::handle($e);
            \Log::info('Error al actualizar el cantón: ' . $this->CountyMessage);
        }
    }
}