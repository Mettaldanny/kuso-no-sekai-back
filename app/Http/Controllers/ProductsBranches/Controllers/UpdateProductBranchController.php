<?php

namespace App\Http\Controllers\ProductsBranches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\ProductsBranches\Applications\GetProductBranch;
use App\Http\Controllers\ProductsBranches\Applications\DeleteProductBranch;
use App\Http\Controllers\ProductsBranches\Applications\CreateProductBranch;

class UpdateProductBranchController extends Controller
{
    public function update(Request $request, $id)
    {
        $alert = 'No se ha podido asignar el producto a la sucursal, intente nuevamente';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        $validator = $this->validateData($request->all());

        if($validator['status'] == false)
        {
            $messages = $validator['messages'];
        }else{

            if(count($request->get('Products')) > 0)
            {
                $deleteProductBranch = new DeleteProductBranch();
                $deleteProductBranch->delete('branch_id', $id);

                $getProductBranch = new GetProductBranch();

                $productsAssigned = 0;

                foreach($request->get('Products') as $product)
                {
                    $getProductBranch->getProductBranchWithJoinsByParam('b.branch_id', $id, 'p.product_id', $product, 1);

                    if($getProductbranch->productBranch != null)
                    {
                        array_push($messages, 'Ya existe el servicio '.$getProductBranch->productBranch->product_name.' asignado en la sucursal '. $getProductBranch->productBranch->branch_name);
                    }else{

                        $dataCreate = [
                            'Product'  =>  $product,
                            'Branch'   =>  $id,
                        ];

                        $productBranch = new CreateProductBranch($dataCreate);
                        $productBranch->create();

                        if($productBranch->productBranchStatus == true)
                        {
                            $productsAssigned +=1;
                        }else{
                            array_push($messages, 'Se ha producido un error al asignar el servicio '. $getProductBranch->productBranch->product_name .' a la sucursal '. $getProductBranch->productBranch->branch_name);
                        }
                    }
                }

                if(count($request->get('Products')) == $productsAssigned)
                {
                    $alert = 'Se ha asignado correctamente los productos a la sucursal';
                    $code = 200;
                    $status = true;
                }
            }
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    private function validateData($data)
    {
        $status = true;
        $messages = [
            'Products.required'    =>  'Los productos son requeridos',
            'Products.min'         =>  'Debe haber al menos 1 producto seleccionado',
        ];

        $infoData = [
            'Products'   =>  'required|array|min:1',
        ];

        $validator = Validator::make($data, $infoData, $messages);

        if($validator->fails())
        {
            $messages = $validator->errors()->all();
            $status = false;
        }

        return [
            'status'    =>  $status,
            'messages'  =>  $messages
        ];
    }
}
