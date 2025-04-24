<?php

namespace App\Http\Controllers\ProductsBranches\Applications;

use App\Http\Controllers\ProductsBranches\Applications\ProductBranch;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateProductBranch extends ProductBranch
{
    public function create()
    {
        $productBranch = new $this->model;
        $productBranch->branch_id   =  $this->productBranch['Branch'];
        $productBranch->product_id  =  $this->productBranch['Product'];

        try{
            if($productBranch->save())
            {
               $this->productBranchStatus = true;
               $this->productBranch = $productBranch;
            }else{
                $productBranchMessage = 'Error al asignar el producto a la sucursal';
            }
        }catch(QueryException $e){
            $this->productBranchMessage = DatabaseErrors::handle($e);
            Log::warning($this->productBranchMessage . ' error en la creación de productos de sucursales.');
        }
    }
}