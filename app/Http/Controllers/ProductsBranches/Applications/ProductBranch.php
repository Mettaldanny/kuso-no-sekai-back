<?php

namespace App\Http\Controllers\ProductsBranches\Applications;

use App\Util\YobelORM;

Abstract Class ProductBranch extends YobelORM
{
    public $productBranch = null;
    public $productsBranches = [];
    public $productBranchStatus = false;
    public $productBranchMessahe = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->productBranch = $data;
        $this->model = "App\Models\ProductBranch";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}