<?php

namespace App\Http\Controllers\InventoryMovements\Applications;

use App\Http\Controllers\InventoryMovements\Applications\InventoryMovement;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;
use Carbon\Carbon;

Class CreateInventoryMovement extends InventoryMovement
{
    public function create()
    {
        $inventoryMovement = $this->model;
        $inventoryMovement->product_id                          =   $this->inventoryMovement['Product'];
        $inventoryMovement->user_id                             =   $this->inventoryMovement['User'];
        $inventoryMovement->inventory_movement_type             =   $this->inventoryMovement['Type'];
        $inventoryMovement->inventory_movement_reference        =   $this->inventoryMovement['Reference'];
        $inventoryMovement->inventory_movement_date             =   Carbon::parse($this->inventoryMovement['Date']);
        $inventoryMovement->inventory_movement_quantity         =   $this->inventoryMovement['Quantity'];
        $inventoryMovement->inventory_movement_price            =   $this->inventoryMovement['Price'];
        $inventoryMovement->inventory_movement_reason           =   $this->inventoryMovement['Reason'];
        $inventoryMovement->inventory_movement_current_stock    =   $this->inventoryMovement['Stock'];

        try{
            if($inventoryMovement->save())
            {
                $this->inventoryMovementStatus == true;
                $this->inventoryMovement = $inventoryMovement;
            }else{
                $this->inventoryMovementMessage = 'Error de base de datos al crear el registro del inventario';
            }
        }catch(\QueryException $e){
            \Log::info($e);
        }
    }
}