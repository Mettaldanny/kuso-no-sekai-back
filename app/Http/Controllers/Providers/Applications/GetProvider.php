<?php

namespace App\Http\Controllers\Providers\Applications;

use App\Http\Controllers\Providers\Applications\Provider;

class GetProvider extends Provider
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->provider = $this->endConsult(1))
            {
                $this->providerStatus = true;
            }
        }else{
            if($this->providers = $this->endConsult($paginate))
            {
                $this->providerStatus = true;
            }
        }
    }

    public function getAllProviders($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getProviderByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getProviderByParams($param1, $value1, $param2, $value2, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                  ->where($param2, $value2);
        $this->objectPaginate($paginate);
    }
}
