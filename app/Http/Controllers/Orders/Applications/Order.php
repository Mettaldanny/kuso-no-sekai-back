<?php

namespace App\Http\Controllers\Orders\Applications;

use App\Utils\Orm;

Abstract Class Order extends Orm
{
  public $order = null;
  public $orders = [];
  public $orderStatus = false;
  public $orderMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->order = $data;
    $this->model = "App\Models\Orders";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
