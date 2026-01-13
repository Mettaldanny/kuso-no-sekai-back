<?php

namespace App\Http\Controllers\Countries\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Countries\Applications\Country;

class DeleteCountry extends Country
{
    public function delete($id)
    {
        $this->initConsult(['country_id']);
        $this->sql->where('country_id', $id);
        
        try{
            if ($this->sql->delete($this->country))
            {
                $this->countryStatus = true;
            }else{
                $this->countryMessage = 'No existe el país.';
            }
        }catch(QueryException $e){

            $this->CountryMessage = DatabaseErrors::handle($e);
            \Log::info('Error al actualizar el país: ' . $this->CountryMessage);
        }
    }
}