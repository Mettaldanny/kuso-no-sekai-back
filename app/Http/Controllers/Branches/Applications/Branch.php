<?php

namespace App\Http\Controllers\Branch\Applications;
use App\Util\YobelORM;

Abstract Class Branch extends YobelORM
{
    public $branch = null;
    public $branches = [];
    public $branchStatus = false;
    public $branchMessage = null;
    public $model;

    public function __construct($country, $data = [] )
    {
        $this->branch = $data;
        $this->model = "App\Models\Branch";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}