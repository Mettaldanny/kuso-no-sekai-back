<?php

namespace App\Http\Controllers\Provinces\Applications;

use App\Http\Controllers\Provinces\Applications\Province;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;
use App\Notifications\TelegramExceptionNotification;

class CreateProvince extends Province
{
    public function create()
    {
        $province = new $this->model;
        $province->province_name     =   $this->province['Name'];
        $province->province_code     =   $this->province['Code'] ?? null;
        $province->country_id        =   $this->province['Country'];

        try{
            if($province->save())
            {
               $this->provinceStatus = true;
               $this->province = $province;               
            }else{
                $this->provinceMessage = 'Error en la base de datos al crear la provincia.';
            }
        }catch(QueryException $e){
            $this->provinceMessage = DatabaseErrors::handle($e);
            TelegramExceptionNotification::toTelegram($e->getSql(), 'Error al crear la provincia' . $this->provinceMessage);
            \Log::warning($e);
        }
    }
}