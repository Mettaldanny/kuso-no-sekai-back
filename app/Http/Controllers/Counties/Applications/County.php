<?php

namespace App\Http\Controllers\Counties\Applications;

use App\Util\YobelORM;

Abstract Class County extends YobelORM
{
    public $county = null;
    public $counties = [];
    public $countyStatus = false;
    public $countyMessage = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->county = $data;
        $this->model = "App\Models\County";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}