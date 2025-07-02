<?php

namespace App\Http\Controllers\Customers\Applications;
use App\Utils\KusoORM;

Abstract Class Customer extends KusoORM
{
    public $orderDetail = null;
    public $orderDetails = [];
    public $orderDetailStatus = false;
    public $orderDetailMessage = null;
    public $model;

    public function __construct($data = [])
    {
        $this->orderDetail = $data;
        $this->model = "App\Models\OrderDetail";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }

}
