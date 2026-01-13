<?php

namespace App\Http\Controllers\OrderDetails\Applications;

use App\Http\Controllers\orderDetails\Applications\OrderDetail;

class GetorderDetail extends OrderDetail
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->orderDetail = $this->endConsult(1))
            {
              $this->orderDetailStatus = true;
            }
        }else{
            if($this->orderDetails = $this->endConsult($paginate))
            {
              $this->orderDetailStatus = true;
            }
        }
    }
}
