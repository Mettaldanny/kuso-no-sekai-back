<?php

namespace App\Http\Controllers\Sequentials\Applications;

use App\Utils\KusoORM;

Abstract Class Sequential extends KusoORM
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