<?php

namespace App\Http\Controllers\InventoryMovements\Applications;

use App\Utils\KusoORM;

Abstract Class InventoryMovement extends KusoORM
{
    public $inventoryMovement = null;
    public $inventoryMovements = [];
    public $inventoryMovementStatus = false;
    public $inventoryMovementMessage = null;
    public $model;

    public function __construct($data = [])
    {
        $this->inventoryModel = $data;
        $this->model = "App\Models\InventoryModel";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }
}