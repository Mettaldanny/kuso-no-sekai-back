<?php

namespace App\Http\Controllers\Companies\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Companies\Applications\Company;

class CreateCompany extends Company
{
    public function create()
    {
        $company = new $this->model;
        $company->company_name          =   Str::upper($this->company['Name']);
        $company->company_social_reason =   Str::upper($this->company['Social_Reason']);
        $company->company_ruc           =   $this->company['Ruc'];
        $company->company_address       =   Str::upper($this->company['Address']) ?? NULL;
        $company->company_phone         =   $this->company['Phone'];
        $company->status_id             =   1;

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
            \Log::info($this->companyMessage . ' error al crear la compañía.');
        }
    }
}
