<?php

namespace App\Http\Controllers\ProductsBranches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductsBranches\Applications\GetProductBranch;
use App\Http\Controllers\ProductsBranches\Controllers\CreateProductBranchController;
use App\Http\Controllers\ProductsBranches\Controllers\DeleteProductBranchController;
use App\Http\Controllers\ProductsBranches\Controllers\UpdateProductBranchController;

class ApiProductBranchController extends Controller
{
    public function store(Request $request)
    {
        $productBranch = new CreateProductBranchController();
        return $productBranch->store($request);
    }

    public function show(string $id)
    {
        $alert = 'No se puede mostrar los productos de las sucursales, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getProductBranch = new GetProductBranch();

            switch($id)
            {
                case 'ProductsOfBranch':
                    $getProductBranch->getProductBranchWithJoinsByParam('branch_id', $request->get('Branch'), 2);

                    if(count($getProductBranch->productsBranches) > 0)
                    {
                        $alert = 'Se ha encontrado los productos de la sucursal';
                        $code = 200;
                        $data = $getProductBranch->productsBranches;
                        $status = true;
                    }
                break;
            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $code,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function update(Request $request, string $id)
    {
        $productBranch = new UpdateProductBranchController();
        return $productBranch->update($request, $id);
    }

    public function destroy(string $id)
    {
        $productBranch = new DeleteProductBranchController();
        return $productBranch->delete($id);
    }
}
