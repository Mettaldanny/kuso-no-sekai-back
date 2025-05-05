<?php

namespace App\Http\Controllers\OrderDetails\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CreateOrderDetailController extends Controller
{
    public function store($id, $details)
    {
        $alert = 'No se pudo crear el detalle de la orden, intente nuevamente';
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $detailsCreated = 0;

                foreach($details as $detail)
                {
                    $createOrderDetails = new CreateOrderDetail($detail, $id);
                    $createOrderDetails->create();

                    $getProduct = new GetProduct();
                    $getProduct->getProductByParam('product_id', $detail['product'], 1);

                    if($createOrderDetails->orderDetailStatus == true)
                    {
                        $detailsCreated += 1;
                    }else{
                        $messages [] = 'Error al crear el detalle del producto ' . $getProduct->product->product_name;
                    }
                }

            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }
}
