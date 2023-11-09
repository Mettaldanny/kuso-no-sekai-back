<?php

namespace App\Http\Controllers\Customers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Str;
use App\Http\Controllers\Customers\Applications\GetCustomer;
use App\Http\Controllers\Customers\Applications\CreateCustomer;

class CreateCustomerController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el cliente, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $validator = self::validateData($data);

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{
                $getCustomer = new GetCustomer();
                $getCustomer->getCustomerByParam('email', Str::lower($request->get('Email')), 1);
                $email = $getCustomer->customer;

                $getCustomer->getCustomerByParam('dni', $request->get('Dni'), 1);
                $dni = $getCustomer->customer;

                if($email == null && $dni == null)
                {
                    $createCustomer = new CreateCustomer($request->all());
                    $createCustomer->create();

                    if($createCustomer->customerStatus == true)
                    {
                        $alert = 'Se ha creado correctamente el cliente';
                        $code = 200;
                        $data = $createCustomer->customer;
                        $status = true;
                    }else{
                        $messages [] = $createCustomer->customerMessage;
                    }
                }else{
                    $messages [] = ($email != null) ? 'El correo electrónico se encuentra ya utilizado por otro cliente' : 'El número de identificación ingresado ya se encuentra utlizado por otro cliente';
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
        }
    }

    private static function validateData($data)
    {
        $messages = [];
        $status = true;

        $customMessages = [
            'Names.required'        =>  'Los nombres son requeridos',
            'Surnames.required'     =>  'Los apellidos del cliente son requeridos',
            'Dni.required'          =>  'La identificación del cliente es requerida',
        ];

        $rules = [
            'Names'     =>  'required',
            'Surnames'  =>  'required',
            'Dni'       =>  'required'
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
