<?php

namespace App\Http\Controllers\Categories\Applications;
use App\Utils\KusoORM;

Abstract Class Category extends KusoORM
{
  public $category = null;
  public $categories = [];
  public $categoryStatus = false;
  public $categoryMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->category = $data;
    $this->model = "App\Models\Categories";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
