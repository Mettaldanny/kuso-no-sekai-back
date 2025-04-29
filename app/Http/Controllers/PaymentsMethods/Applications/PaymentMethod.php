<?php

namespace App\Http\Controllers\PaymentsMethods\Applications;
use App\Utils\KusoORM;

Abstract Class PaymentMethod extends KusoORM
{
  public $paymentMethod = null;
  public $paymentsMethods = [];
  public $paymentMethodStatus = false;
  public $paymentMethodMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->paymentMethod = $data;
    $this->model = "App\Models\PaymentsMethods";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
