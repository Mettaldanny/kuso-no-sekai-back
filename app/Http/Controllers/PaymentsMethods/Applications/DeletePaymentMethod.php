<?php

namespace App\Http\Controllers\PaymentsMethods\Applications;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\PaymentsMethods\Applications\PaymentMethod;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class DeletePaymentMethod extends PaymentMethod
{
    public function delete($id)
    {
        $this->initConsult(['payment_method_id']);
        $this->sql->where('payment_method_id', $id);
        
        try{
            if ($this->sql->delete($this->paymentMethod))
            {
                $this->paymentMethodStatus = true;
            }else{
                $this->paymentMethodMessage = 'Error de base de datos al eliminar el método de pago.';
            }
        }catch(QueryException $e){

            $this->PaymentMethodMessage = DatabaseErrors::handle($e);
            Log::info('Error al eliminar el método de pago: ' . $this->PaymentMethodMessage);
        }
    }
}