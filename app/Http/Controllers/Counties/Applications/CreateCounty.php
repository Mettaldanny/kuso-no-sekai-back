<?php

namespace App\Http\Controllers\Counties\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Counties\Applications\County;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateCounty extends County
{
    public function create()
    {
        $county = new $this->model;
        $county->county_name     =  $this->county['Name'];
        $county->county_code     =  $this->county['Code'] ?? null;
        $county->province_id     =  $this->county['Province'];

        try{
            if($county->save())
            {
               $this->countyStatus = true;
               $this->county = $county;               
            }else{
                $this->countyMessage = 'Error en la base de datos al guardar el cantón';
            }
        }catch(QueryException $e){

            $this->countyMessage = DatabaseErrors::handle($e);
            Log::info('Error al crear el cantón: ' . $this->countyMessage);
        }
    }
}