<?php

namespace App\Http\Controllers\Companies\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Companies\Applications\Company;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateCompany extends Company
{
    public function create()
    {
        $company = new $this->model;
        $company->name          =   Str::upper($this->company['Name']);
        $company->social_reason =   Str::upper($this->company['Social_Reason']);
        $company->ruc           =   $this->company['Ruc'];
        $company->address       =   Str::upper($this->company['Address']) ?? NULL;
        $company->status_id     =   1;

        try{
            if($company->save())
            {
               $this->companyStatus = true;
               $this->company = $company;
            }else{
                $this->companyMessage = 'Error de base de datos al crear la compañía.';
            }
        }catch(QueryException $e){

            $this->companyMessage = DatabaseErrors::handle($e);
            Log::info($this->companyMessage . ' error al crear la compañía.');
        }
    }
}
