<?php

namespace App\Http\Controllers\Companies\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Companies\Applications\Company;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateCompany extends Company
{
    public function update($id)
    {
        $this->initConsult(['company_id']);
        $this->sql->where('company_id', $id);
        
        try{
            if($this->sql->update($this->company))
            {
                $this->companyStatus = true;
            }else{
                $this->companyMessage = 'No hay información para actualizar de la compañía.';
            }
        }catch(QueryException $e){
            $this->companyMessage = DatabaseErrors::handle($e);
            Log::info('Error al actualizar la compañía: ' . $this->companyMessage);
        }
    }
}