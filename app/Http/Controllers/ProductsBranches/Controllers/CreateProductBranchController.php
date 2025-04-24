<?php

namespace App\Http\Controllers\ProductsBranches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CreateProductBranchController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido asignar el producto a la sucursal, intente nuevamente';
        $status = false;
        $messages = [];
        $data = [];

        $validator = $this->validateData($request->all());

        if($validator['status'] == false)
        {
            $messages = $validator['messages'];
        }else{

            $branchesAssigned = 0;

            foreach($request->get('branches') as $branch)
            {
                $productsAssigned = 0;

                foreach($request->get('products') as $product)
                {
                    $getProductBranch = new GetProductBranch();
                    $getProductBranch->getProductBranchWithJoinsByParam('b.branch_id', $branch, 'p.product_id', $product, 1);

                    if($getProductbranch->productBranch != null)
                    {
                        array_push($messages, 'Ya existe el producto '.$getProductBranch->productBranch->product_name.' asignado en la sucursal '. $getProductBranch->productBranch->branch_name);
                    }else{

                        $dataCreate = [
                            'Product'   =>  $product,
                            'Branch'    =>  $branch,
                        ];

                        $createProductBranch = new CreateProductBranch($dataCreate);
                        $createProductBranch->create();

                        if($productBranch->productBranch != null)
                        {
                            $productsAssigned += 1;

                        }else{
                            array_push($messages, 'Se ha producido un error al agregar el producto '. $getProductBranch->productBranch->product_name .' a la sucursal '. $getProductBranch->productBranch->branch_name);
                        }
                    }
                }

                if(count($request->get('products')) == $productsAssigned)
                {
                    $branchesAssigned += 1;
                }
            }

            if(count($request->get('branches')) == $branchesAssigned)
            {
                $alert = 'Se ha asignado exitosamente los productos a las sucursales';
                $status = true;
            }

        }
        return [
            'alert'     =>  $alert,
            'status'    =>  $status,
            'messages'  =>  $messages,
            'data'      =>  $data
        ];
    }

    private function validateData($data)
    {
        $status = true;
        $messages = [];

        $customMessages = [
            'Products.required' =>  'Los productos son requeridos',
            'Products.min'      =>  'Debe haber al menos 1 producto seleccionado',
            'Branches.required' =>  'Las sucursales son requeridas',
            'Branches.min'      =>  'Debe haber mínimo 1 sucursal seleccionada'
        ];

        $rules = [
            'Branches'  =>  'required|array|min:1',
            'Products'  =>  'required|array|min:1',
        ];

        $validator = Validator::make($data, $rules, $customMessages);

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
