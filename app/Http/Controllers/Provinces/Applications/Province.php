<?php

namespace App\Http\Controllers\Provinces\Applications;

use App\Util\Orm;

Abstract Class Province extends Orm
{
    public $province = null;
    public $provinces = [];
    public $provinceStatus = false;
    public $provinceMessage = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->province = $data;
        $this->model = "App\Models\Provinces";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}