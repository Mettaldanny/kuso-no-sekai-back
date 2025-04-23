<?php

namespace App\Http\Controllers\Companies\Applications;
use App\Util\YobelORM;

Abstract Class Company extends YobelORM
{
    public $company = null;
    public $companies = [];
    public $companyStatus = false;
    public $companyMessage = null;
    public $model;

    public function __construct($data = [] )
    {
        $this->company = $data;
        $this->model = "App\Models\Company";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}