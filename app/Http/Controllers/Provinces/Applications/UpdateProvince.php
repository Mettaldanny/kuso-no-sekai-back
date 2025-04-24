<?php

namespace App\Http\Controllers\Provinces\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Provinces\Applications\Province;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateProvince extends Province
{
    public function update($id)
    {
        $this->initConsult(['province_id']);
        $this->sql->where('province_id', $id);
        
        try{
            if ($this->sql->update($this->province))
            {
                $this->provinceStatus = true;
            }else{
                $this->provinceMessage = 'No hay información que actualizar de la provincia.';
            }
        }catch(QueryException $e){

            $this->ProvinceMessage = DatabaseErrors::handle($e);
            Log::info('Error al actualizar la provincia: ' . $this->ProvinceMessage);
        }
    }
}