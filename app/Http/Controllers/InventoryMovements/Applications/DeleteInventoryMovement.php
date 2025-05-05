<?php

namespace App\Http\Controllers\InventoryMovements\Applications;

use App\Http\Controllers\InventoryMovements\Applications\InventoryMovement;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class DeleteInventoryMovement extends InventoryMovement
{
    public function delete($id)
    {
        $this->initConsult();
        $this->sql->where('inventory_movement_id', $id);

        try{
            if($this->sql->delete($this->inventoryMovement))
            {
                $this->inventoryMovementStatus == true;
            }else{
                $this->inventoryMovementMessage = 'Error de base de datos al eliminar el registro del inventario';
            }
        }catch(\QueryException $e){
            $this->inventoryMovementMessage =  DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}