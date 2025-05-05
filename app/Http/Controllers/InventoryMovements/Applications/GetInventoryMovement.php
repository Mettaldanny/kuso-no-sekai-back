<?php

namespace App\Http\Controllers\InventoryMovements\Applications;

use App\Http\Controllers\InventoryMovements\Applications\InventoryMovement;

class GetInventoryMovement extends InventoryMovement
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->inventoryMovement = $this->endConsult(1))
            {
                $this->inventoryMovementStatus = true;
            }
        }else{
            if($this->inventoryMovements = $this->endConsult($paginate))
            {
                $this->inventoryMovementStatus = true;
            }
        }
    }

    public function getInventoryMovementByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);

        $this->objectPaginate($paginate);
    }
}