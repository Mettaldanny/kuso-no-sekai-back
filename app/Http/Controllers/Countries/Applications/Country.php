<?php

namespace App\Http\Controllers\Countries\Applications;

use App\Util\YobelORM;

Abstract Class Country extends YobelORM
{
    public $country = null;
    public $countries = [];
    public $countryStatus = false;
    public $countryMessage = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->country = $data;
        $this->model = "App\Models\Country";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}