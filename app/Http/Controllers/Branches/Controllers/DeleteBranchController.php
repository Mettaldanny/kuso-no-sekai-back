<?php

namespace App\Http\Controllers\Branches\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Orders\Applications\GetOrder;
use App\Http\Controllers\ProductsBranches\Applications\GetProductBranch;

class DeleteBranchController extends Controller
{
    public function delete($id)
    {
        $alert = 'No se ha podido eliminar la sucursal, intente nuevamente';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getOrder = new GetOrder();
            $getOrder->getOrderByParam('branch_id', $id, 2);

            if(count($getOrder->orders) > 0)
            {
                $messages [] = "No se puede eliminar la sucursal, tiene órdenes vinculadas.";
            }

            $getProductBranch = new GetProductBranch();
            $getProductBranch->getProductBranchByParam('branch_id', $id, 2);

            if(ount($getProductBranch->productBranches) > 0)
            {
                $messages [] = "No se puede eliminar la sucursal, tiene productos vinculados.";
            }

            if(count($messages) == 0)
            {
                $deleteBranch = new DeleteBranch();
                $deleteBranch->delete($id);

                if($deleteBranch->branchStatus == true)
                {
                    $alert = "Se ha eliminado correctamente la sucursal.";
                }else{
                    $alert = $deleteBranch->branchMessage;
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
            $alert = $e->getMessage();
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status,
        ];
    }
}
