<?php

namespace App\Http\Controllers\InventoryMovements\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\InventoryMovements\Applications\GetInventoryMovement;
use App\Http\Controllers\InventoryMovements\Controllers\CreateInventoryMovementController;

class ApiInventoryMovementController extends Controller
{
    public function store(Request $request)
    {
        $inventoryMovement = new CreateInventoryMovementController();
        return $inventoryMovement->store($request);
    }

    public function show(string $id)
    {
        $alert = 'No se puede mostrar el inventario del producto, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getInventoryMovement = new GetInventoryMovement();

            switch($id)
            {
            }
        }catch(\Exception $e){
            \log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $code,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

}
