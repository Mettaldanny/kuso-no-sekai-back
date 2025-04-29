<?php

namespace App\Http\Controllers\PaymentsMethods\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\PaymentsMethods\Applications\GetPaymentMethod;
use App\Http\Controllers\PaymentsMethods\Controllers\CreatePaymentsMethodsController;
use App\Http\Controllers\PaymentsMethods\Controllers\DeletePaymentsMethodsController;

class ApiPaymentsMethodsController extends Controller
{
    public function store(Request $request)
    {
        $payment = new CreatePaymentsMethodsController();
        return $payment->store($request);
    }

    public function show(string $id)
    {
        $alert = 'No se puede mostrar el cantón, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getPaymentMethod = new GetPaymentMethod();

            switch($id)
            {
                case 'allPaymentMethods':
                    $getPaymentMethod->getAllPaymentsMethods(2);

                    if(count($getPaymentMethod->paymentsMethods) > 0)
                    {
                        $alert = 'Se ha encontrado los métodos de pago.';
                        $code = 200;
                        $data = $getPaymentMethod->paymentsMethods;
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

    public function destroy(string $id)
    {
        $payment = new DeletePaymentsMethodsController();
        return $payment->delete($id);
    }
}
