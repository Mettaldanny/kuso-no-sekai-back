<?php

namespace App\Http\Controllers\Customers\Applications;

use App\Http\Controllers\Customers\Applications\Customer;

class GetCustomer extends Customer
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->customer = $this->endConsult(1))
            {
              $this->customerStatus = true;
            }
        }else{
            if($this->customers = $this->endConsult($paginate))
            {
              $this->customerStatus = true;
            }
        }
    }

    public function getAllCustomers($paginate, $select = ['*'])
    {
        $this->initConsult($select);

        $this->objectPaginate($paginate);
    }

    public function getCustomerByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    
}
