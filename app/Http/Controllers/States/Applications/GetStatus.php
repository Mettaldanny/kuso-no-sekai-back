<?php

namespace App\Http\Controllers\States\Applications;

use App\Http\Controllers\States\Applications\Status;

class GetStatus extends Status
{
    public function getAllStates($paginate, $select = ['*'])
    {
      $this->initConsult($select);
      $this->objectPaginate($paginate);
    }

    public function getStatusByParam($param, $value, $paginate, $select = ['*'])
    {
      $this->initConsult($select);
      $this->sql->where($param, $value);
      $this->objectPaginate($paginate);
    }

    private function objectPaginate($paginate)
    {
      if($paginate == 1)
      {
        if($this->status = $this->endConsult(1))
        {
          $this->statusStatus = true;
        }
      }else{
        if($this->states = $this->endConsult($paginate))
        {
          $this->statusStatus = true;
        }
      }
    }
}
