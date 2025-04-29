<?php

namespace App\Http\Controllers\PaymentsMethods\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\PaymentsMethods\Applications\GetPaymentMethod;
use App\Http\Controllers\PaymentsMethods\Applications\DeletePaymentMethod;

class DeletePaymentsMethodsController extends Controller
{
    public function delete($id)
    {
        $alert = 'No se pudo crear el método de pago, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;
    
        try{
            $getPaymentMethod = new GetPaymentMethod();
            $getPaymentMethod->getPaymentMethodByParam('payment_method_id', $id, 1);

            if($getPaymentMethod->paymentMethod != null)
            {
                $deletePaymentMethod = new DeletePaymentMethod();
                $deletePaymentMethod->delete($id);

                if($deletePaymentMethod->paymentMethodStatus == true)
                {
                    $alert = 'Se ha eliminado correctamente el método de pago.';
                    $code = 200;
                    $status = true;
                }else{
                    $messages [] = $deletePaymentMethod->paymentMethodMessage;
                }
            }else{
                $alert = 'El método de pago ya fue eliminado.';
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
}
