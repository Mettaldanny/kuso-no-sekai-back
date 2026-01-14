<?php

namespace App\Http\Controllers\Sequentials\Applications;

use App\Utils\Orm;

Abstract Class Sequential extends Orm
{
    public $sequential = null;
    public $sequentials = [];
    public $sequentialStatus = false;
    public $sequentialMessage = null;
    public $model;
  
    public function __construct($data = [])
    {
      $this->sequential = $data;
      $this->model = "App\Models\Sequentials";
    }
  
    public function initConsult($select = ['*'])
    {
      $this->sql = $this->model::select($select);
    }
}