<?php

namespace App\Http\Controllers\Supplies\Applications;
use App\Utils\KusoORM;

Abstract Class Supply extends KusoORM
{
  public $supply = null;
  public $supplies = [];
  public $supplyStatus = false;
  public $supplyMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->supply = $data;
    $this->model = "App\Models\Supplies";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
