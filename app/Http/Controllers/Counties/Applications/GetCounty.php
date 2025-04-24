<?php

namespace App\Http\Controllers\Counties\Applications;

use App\Http\Controllers\Counties\Applications\County;

class GetCounty extends County
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->county = $this->endConsult(1);
        }else{
            $this->counties = $this->endConsult($paginate);
        }
    }

    public function getAllCounties($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getCountyByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getCountyByParams($param, $value, $param2, $value2, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->where($param2, $value2);
        $this->objectPaginate($paginate);
    }
}
