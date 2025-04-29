<?php

namespace App\Http\Controllers\PaymentsMethods\Applications;

use App\Http\Controllers\PaymentsMethods\Applications\PaymentMethod;

class GetPaymentMethod extends PaymentMethod
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->paymentMethod = $this->endConsult(1);
        }else{
            $this->paymentsMethods = $this->endConsult($paginate);
        }
    }

    public function getAllPaymentsMethods($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getPaymentMethodByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getPaymentMethodByParams($param, $value, $param2, $value2, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->where($param2, $value2);
        $this->objectPaginate($paginate);
    }
}
