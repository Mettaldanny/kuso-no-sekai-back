<?php

namespace App\Http\Controllers\Branch\Applications;
use App\Http\Controllers\Branch\Applications\Branch;
use DB;

class GetBranch extends Branch
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->branch = $this->endConsult(1);
        }else{
            $this->branches = $this->endConsult($paginate);
        }
    }

    public function getAllBranches($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getBranchByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getBranchesJoinCompanies($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->whereIn($param, $value)
                  ->join('companies', 'companies.company_id', 'branches.company_id');
        $this->objectPaginate($paginate);
    }

}
