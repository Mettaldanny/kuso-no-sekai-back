<?php

namespace App\Http\Controllers\ProductsBranches\Applications;

use App\Http\Controllers\ProductsBranches\Applications\ProductBranch;

class GetProductBranch extends ProductBranch
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->productBranch = $this->endConsult(1);
        }else{
            $this->productsBranches = $this->endConsult($paginate);
        }
    }

    public function getAllProductBranches($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->join('products as p', 'p.product_id', 'products_branches.product_id')
                  ->join('branches as b', 'b.branch_id', 'products_branches.branch_id');
        $this->objectPaginate($paginate);
    }

    public function getProductBranchByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }    

    public function getProductBranchByParams($param, $value, $param2, $value2, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                  ->where($param2, $value2);
        $this->objectPaginate($paginate);
    }

    public function getProductBranchWithJoinsByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->join('products as p', 'p.product_id', 'products_branches.product_id')
                    ->join('branches as b', 'b.branch_id', 'products_branches.branch_id');
        $this->objectPaginate($paginate);
    }
}