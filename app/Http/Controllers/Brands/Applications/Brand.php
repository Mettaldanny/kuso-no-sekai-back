<?php

namespace App\Http\Controllers\Brands;

use App\Util\Orm;

Abstract Class Brand extends Orm
{
    public $brand = null;
    public $brands = [];
    public $brandStatus = false;
    public $brandMessage = null;
    public $model;

    public function __construct($country, $data = [] )
    {
        $this->brand = $data;
        $this->model = "App\Models\Brand";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }
}