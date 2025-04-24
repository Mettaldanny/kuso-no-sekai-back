<?php

namespace App\Http\Controllers\Provinces\Applications;

use App\Util\YobelORM;

Abstract Class Province extends YobelORM
{
    public $province = null;
    public $provinces = [];
    public $provinceStatus = false;
    public $provinceMessage = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->province = $data;
        $this->model = "App\Models\Province";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}