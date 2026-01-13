<?php

namespace App\Http\Controllers\Orders\Applications;

use App\Http\Controllers\Orders\Applications\Order;

class GetOrder extends Order
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->order = $this->endConsult(1))
            {
              $this->orderStatus = true;
            }
        }else{
            if($this->orders = $this->endConsult($paginate))
            {
              $this->orderStatus = true;
            }
        }
    }

    public function getAllOrders($paginate, $select = ['*'])
    {
        $this->initConsult($select);

        $this->objectPaginate($paginate);
    }

    public function getOrderByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }
}
