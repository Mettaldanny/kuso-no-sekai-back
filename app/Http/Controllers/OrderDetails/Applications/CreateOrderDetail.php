<?php

namespace App\Http\Controllers\OrderDetails\Applications;

use App\Http\Controllers\OrderDetails\Applications\OrderDetail;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateOrderDetail extends OrderDetail
{
    public function create()
    {
        $orderDetail = new $this->model;
        $orderDetail->order_id                  =   $this->orderDetail['Order'];
        $orderDetail->product_id                =   $this->orderDetail['Product'];
        $orderDetail->order_detail_quantity     =   $this->orderDetail['Quantity'];
        $orderDetail->order_detail_price        =   $this->orderDetail['Price'];
        $orderDetail->order_detail_disccount    =   $this->orderDetail['Disccount'];
        $orderDetail->order_detail_subtotal     =   $this->orderDetail['Subtotal'];

        try{

            if($orderDetail->save())
            {
                $this->orderDetail = $orderDetail;
                $this->orderDetailStatus = true;
            }else{
                $this->orderDetailMessage = 'Error de base de datos al crear el detalle de la órden.';
            }
        }catch(QueryException $e){
            $this->orderDetailMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}