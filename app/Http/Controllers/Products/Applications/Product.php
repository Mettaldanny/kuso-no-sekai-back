<?php

namespace App\Http\Controllers\Products\Applications;
use App\Utils\KusoORM;

Abstract Class Product extends KusoORM
{
  public $product = null;
  public $products = [];
  public $productStatus = false;
  public $productMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->product = $data;
    $this->model = "App\Models\Products";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
