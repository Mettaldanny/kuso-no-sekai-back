<?php

namespace App\Http\Controllers\Countries\Applications;

use App\Http\Controllers\Countries\Applications\Country;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateCountry implements Country
{
    public function create()
    {
        $country = new $this->model;
        $country->country_currency  =   $this->country['Currency'];
        $country->country_code      =   $this->country['Code'];
        $country->country_name      =   $this->country['Name'];

        try{
            if($country->save())
            {
                $this->country = $country;
                $this->countryStatus = true;
            }else{
                $this->countryMessage = 'Error de base de datos al crear el país';
            }

        }catch(\QueryException $e){

            $this->countryMessage = DatabaseErrors::handle($e);
            \Log::info('Error al crear el país: ' . $this->countryMessage);
        }
    }
}
