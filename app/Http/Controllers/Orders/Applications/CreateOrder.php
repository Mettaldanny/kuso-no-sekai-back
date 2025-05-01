<?php

namespace App\Http\Controllers\Orders\Applications;

use App\Http\Controllers\Orders\Applications\Order;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateOrder extends Orders
{
    public function create()
    {
        $order = new $this->model;
        $order->order_date          =   $this->order['Issue_Date'];
        $order->order_number        =   $this->order['Number'];
        $order->order_tip           =   $this->order['Tip'];
        $order->customer_id         =   $this->order['Customer'];
        $order->branch_id           =   $this->order['Branch'];
        $order->payment_method_id   =   $this->order['Payment'];
        $order->user_id             =   $this->order['User'];

        try{

            if($order->save())
            {
                $this->order = $order;
                $this->orderStatus = true;
            }else{
                $this->orderMessage = 'Error de base de datos al crear la órden.';
            }
        }catch(QueryException $e){
            $this->orderMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}