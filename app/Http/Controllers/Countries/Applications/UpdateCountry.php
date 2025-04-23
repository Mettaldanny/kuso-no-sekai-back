<?php

namespace App\Http\Controllers\Countries\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Countries\Applications\Country;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateCountry extends Country
{
    public function update($id)
    {
        $this->initConsult(['country_id']);
        $this->sql->where('country_id', $id);
        
        try{
            if ($this->sql->update($this->country))
            {
                $this->countryStatus = true;
            }else{
                $this->countryMessage = 'No hay información que actualizar del país.';
            }
        }catch(QueryException $e){

            $this->CountryMessage = DatabaseErrors::handle($e);
            Log::info('Error al actualizar el país: ' . $this->CountryMessage);
        }
    }
}