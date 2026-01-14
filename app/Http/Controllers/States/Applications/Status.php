<?php

namespace App\Http\Controllers\States\Applications;
use App\Utils\Orm;

Abstract Class Status extends Orm
{
  public $status = null;
  public $states = [];
  public $statusStatus = false;
  public $stateMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->state = $data;
    $this->model = "App\Models\States";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
