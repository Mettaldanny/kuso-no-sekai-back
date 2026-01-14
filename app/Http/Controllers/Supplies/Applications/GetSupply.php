<?php

namespace App\Http\Controllers\Supplies\Applications;

use App\Http\Controllers\Supplies\Applications\Supply;

class GetSupply extends Supply
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->supply = $this->endConsult(1))
            {
              $this->supplyStatus = true;
            }
        }else{
            if($this->supplies = $this->endConsult($paginate))
            {
              $this->supplyStatus = true;
            }
        }
    }

    public function getAllSupplies($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getSupplyByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }
}
