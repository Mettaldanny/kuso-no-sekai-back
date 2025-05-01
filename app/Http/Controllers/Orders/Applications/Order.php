<?php

namespace App\Http\Controllers\Customers\Applications;
use App\Utils\KusoORM;

Abstract Class Customer extends KusoORM
{
  public $customer = null;
  public $customers = [];
  public $customerStatus = false;
  public $customerMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->customer = $data;
    $this->model = "App\Models\Customers";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
