<?php

namespace App\Http\Controllers\Providers\Applications;
use App\Utils\KusoORM;

Abstract Class Provider extends KusoORM
{
  public $provider = null;
  public $providers = [];
  public $providerStatus = false;
  public $providerMessage = null;
  public $model;

  public function __construct($data = [])
  {
    $this->provider = $data;
    $this->model = "App\Models\Providers";
  }

  public function initConsult($select = ['*'])
  {
    $this->sql = $this->model::select($select);
  }

}
