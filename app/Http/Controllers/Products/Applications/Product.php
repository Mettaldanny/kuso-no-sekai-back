<?php

namespace App\Http\Controllers\Products\Applications;

use App\Util\Orm;

Abstract Class Product extends Orm
{
    public $product;
    public $products;
    public $productStatus;
    public $productMessage;
    public $model;

    public function __construct($data = [])
    {
        $this->product = $data;
        $this->model = "APpp\Models\Products";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}