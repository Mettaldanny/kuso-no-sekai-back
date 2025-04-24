<?php

namespace App\Http\Controllers\Provinces\Applications;

use App\Http\Controllers\Provinces\Applications\Province;

class GetProvince extends Province
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->province = $this->endConsult(1);
        }else{
            $this->provinces = $this->endConsult($paginate);
        }
    }

    public function getAllProvinces($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getProvinceByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getProvinceByParams($param, $value,$param2, $value2, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->where($param2, $value2);
        $this->objectPaginate($paginate);
    }
}