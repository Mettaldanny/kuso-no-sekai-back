<?php

namespace App\Http\Controllers\Users\Applications;

use App\Http\Controllers\Users\Applications\User;

class GetUser extends User
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->user = $this->endConsult(1))
            {
              $this->userStatus = true;
            }
        }else{
            if($this->users = $this->endConsult($paginate))
            {
              $this->userStatus = true;
            }
        }
    }

    public function getAllUsers($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getUserByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }
}
