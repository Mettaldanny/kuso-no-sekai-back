<?php

namespace App\Http\Controllers\PaymentsMethods\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\PaymentsMethods\Applications\PaymentMethod;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreatePaymentMethod extends PaymentMethod
{
    public function create()
    {
        $paymentMethod = new $this->model;
        $paymentMethod->paymentMethod_name     =  $this->paymentMethod['Name'];
        $paymentMethod->paymentMethod_code     =  $this->paymentMethod['Code'] ?? null;

        try{
            if($paymentMethod->save())
            {
               $this->paymentMethodStatus = true;
               $this->paymentMethod = $paymentMethod;               
            }else{
                $this->paymentMethodMessage = 'Error en la base de datos al guardar el método de pago';
            }
        }catch(QueryException $e){

            $this->paymentMethodMessage = DatabaseErrors::handle($e);
            Log::info('Error al crear el método de pago: ' . $this->paymentMethodMessage);
        }
    }
}