<?php

namespace App\Http\Controllers\Countries\Applications;

use App\Http\Controllers\Countries\Applications\Country;

class GetCountry extends Country
{
    public function getAllCountries($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getCountryByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->country = $this->endConsult(1);
        }else{
            $this->countries = $this->endConsult($paginate);
        }
    }

}