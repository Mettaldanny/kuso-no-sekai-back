<?php

namespace App\Http\Controllers\Companies\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Companies\Applications\Company;

class DeleteCompany extends Company
{
    public function delete($id)
    {
        $this->initConsult(['company_id']);
        $this->sql->where('company_id', $id);
        
        try{
            if($this->sql->delete($this->company))
            {
                $this->companyStatus = true;
            }else{
                $this->companyMessage = 'No existe la compañía.';
            }
        }catch(QueryException $e){
            $this->companyMessage = DatabaseErrors::handle($e);
            \Log::info('Error al eliminar la compañía: ' . $this->companyMessage);
        }
    }
}