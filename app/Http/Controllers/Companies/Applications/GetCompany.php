<?php

namespace App\Http\Controllers\Companies\Applications;
use App\Http\Controllers\Companies\Applications\Company;

class GetCompany extends Company
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->company = $this->endConsult(1);
        }else{
            $this->companies = $this->endConsult($paginate);
        }
    }

    public function getAllCompanies($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getCompanyByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }    
}