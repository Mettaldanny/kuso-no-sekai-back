<?php

namespace App\Http\Controllers\ProductsBranches\Applications;

use App\Http\Controllers\ProductsBranches\Applications\ProductBranch;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class DeleteProductBranch extends ProductBranch
{
    public function delete($param, $value)
    {
        $this->initConsult(['product_branch_id']);
        $this->sql->where($param, $value);
        
        try{
            if ($this->sql->delete($this->productBranch))
            {
                $this->productBranchStatus = true;
            }else{
                $this->productBranchMessage = 'Error de base de datos al eliminar el producto de la sucursal.';
            }
        }catch(QueryException $e){

            $this->productBranchMessage = DatabaseErrors::handle($e);
            \Log::info('Error al eliminar el producto de la sucursal: ' . $this->productBranchMessage);
        }
    }
}