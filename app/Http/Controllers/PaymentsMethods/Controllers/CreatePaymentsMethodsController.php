<?php

namespace App\Http\Controllers\PaymentsMethods\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\PaymentsMethods\Applications\GetPaymentMethod;
use App\Http\Controllers\PaymentsMethods\Applications\CreatePaymentMethod;

class CreatePaymentsMethodsController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se pudo crear el método de pago, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $getPaymentMethod = new GetPaymentMethod();
                $getPaymentMethod->getPaymentMethodByParam('payment_method_name', $request->get('Name'), 1);

                if($getPaymentMethod->paymentMethod == null)
                {
                    $createPaymentMethod = new CreatePaymentMethod($request->all());
                    $createPaymentMethod->create();

                    if($createPaymentMethod->paymentMethodStatus == true)
                    {
                        $alert = 'Se ha creado el método de pago.';
                        $code = 200;
                        $data = $createPaymentMethod->paymentMethod;
                        $status = true;
                    }else{
                        $messages [] = $createPaymentMethod->paymentMethodMessage;
                    }
                }else{
                    $alert = 'Ya existe el método de pago creado.';
                }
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

    private function validateData($data)
    {
        $status = true;
        $messages = [];

        $rules = [
            'Name'      =>  'required',
        ];

        $customMessages = [
            'Name.required'         =>  'El nombre es requerido.',
        ];

        $validator = Validator::make($data, $rules, $messages);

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
