<?php

namespace App\Http\Controllers\ProductsBranches\Applications;

use App\Util\Orm;

Abstract Class ProductBranch extends Orm
{
    public $productBranch = null;
    public $productsBranches = [];
    public $productBranchStatus = false;
    public $productBranchMessahe = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->productBranch = $data;
        $this->model = "App\Models\ProductsBranches";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}