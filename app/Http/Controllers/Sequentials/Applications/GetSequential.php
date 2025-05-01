<?php

namespace App\Http\Controllers\Sequentials\Applications;

use App\Http\Controllers\Sequentials\Applications\Sequential;

class GetSequential extends Sequential
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->sequential = $this->endConsult(1);
        }else{
            $this->sequentials = $this->endConsult($paginate);
        }
    }

    public function getAllSequentials($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getSequentialByParamJoinBranch($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->join('branches as b', 'b.branch_id', 'sequentials.branch_id')
                    ->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getSequentialByParamOrdered($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->orderBy('sequential_id', 'desc');
        $this->objectPaginate($paginate);
    }
}