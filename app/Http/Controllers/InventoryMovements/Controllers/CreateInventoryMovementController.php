<?php

namespace App\Http\Controllers\InventoryMovements\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Products\Applications\UpdateProduct;
use App\Http\Controllers\InventoryMovements\Applications\GetInventoryMovement;
use App\Http\Controllers\InventoryMovements\Applications\CreateInventoryMovement;
use App\Http\Controllers\InventoryMovements\Applications\DeleteInventoryMovement;

class CreateInventoryMovementController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el registro del inventario, intente nuevamente.';
        $code  = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $getProduct = new GetProduct();
                $getProduct->getProductByParam('product_id', $request->get('Product'), 1);

                if($getProduct->product != null)
                {
                    if($request->get('Type') == 'Ingreso')
                    {
                        $stock = $getProduct->product->product_quantity + $request->get('Quantity');
                    }else{
                        $stock = $getProduct->product->product_quantity - $request->get('Quantity');
                    }

                    $createInventoryMovement = new CreateInventoryMovement([
                        'Product'       =>  $request->get('Product'),
                        'User'          =>  $request->get('User'),
                        'Type'          =>  $request->get('Type'),
                        'Quantity'      =>  $request->get('Quantity'),
                        'Price'         =>  $request->get('Price'),
                        'Reason'        =>  $request->get('Reason'),
                        'Reference'     =>  $request->get('Reference'),
                        'Stock'         =>  $stock
                    ]);

                    $createInventoryMovement->create();
    
                    if($createInventoryMovement->inventoryMovementStatus == true)
                    {
                        $updateProduct = new UpdateProduct(['product_quantity' =>  $stock]);
                        $updateProduct->update($request->get('Product'));
    
                        if($updateProduct->productStatus == true)
                        {
                            $alert = 'Se ha creado exitosamente el registro de inventario del producto.';
                            $code = 200;
                            $data = $createInventoryMovement->inventoryMovement;
                            $status = true;
                        }else{
                            $deleteInventoryMovement = new DeleteInventoryMovement();
                            $deleteInventoryMovement( $createInventoryMovement->inventoryMovement->inventory_movement_id);
                        }
                    }else{
                        $messages [] = $createInventoryMovement->inventoryMovementMessage;
                    }
                }else{
                    $alert = 'El producto no existe.';
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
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
        $messages = [];
        $status = true;

        $customMessages = [
            'User.required'         =>  'El usuario que realiza el ingreso es requerido',
            'Product.required'      =>  'El producto es requerido.',
            'Quantity.required'     =>  'La cantidad es requerida.',
            'Price.required'        =>  'El precio es requerido.',
            'Type.required'         =>  'El tipo de transacción es requerida.',
            'Reference.required'    =>  'La referencia es requerida.',
            'Reason.required'       =>  'El motivo de creación del inventario es requerido.'
        ];

        $rules = [
            'Product'       =>  'required',
            'Quantity'      =>  'required|numeric',
            'Price'         =>  'required|numeric',
            'Type'          =>  'required',
            'Reference'     =>  'required'
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if($validator->fails())
        {
            $messages = $validator->errors()->all();
            $status = false;
        }

        return [
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }
}
