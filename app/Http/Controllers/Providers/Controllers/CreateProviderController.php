<?php

namespace App\Http\Controllers\Providers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Providers\Applications\GetProvider;
use App\Http\Controllers\Providers\Applications\CreateProvider;

class CreateProviderController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el proveedor, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = true;

        try{

            $validator = $this->validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $validateName = $this->validateName($request->get('Name'));
                $validateRuc = $this->validateRuc($request->get('Ruc'));
    
                if($validateName['status'] == true && $validateRuc['status'] == true)
                {
                    $createProvider = new CreateProvider($request->all());
                    $createProvider->create();
    
                    if($createProvider->providerStatus == true)
                    {
                        $alert = 'Se ha creado exitosamente el proveedor';
                        $code = 200;
                        $data = $createProvider->provider;
                        $status = true;
                    }else{
                        $messages [] = $createProvider->providerMessage;
                    }
                }
    
                if($validateName['status'] == false)
                {
                    $messages [] = $validateName['alert'];
                }
    
                if($validateRuc['status'] == false)
                {
                    $messages [] = $validateRuc['alert'];
                }
            }

        }catch(\Exception $e){
            Log::warning($e->getMessage());
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    private function validateName($name)
    {
        $alert = null;
        $status = true;
        
        $getProvider = new GetProvider();
        $getProvider->getProviderByParam('provider_tradename', Str::upper($name), 1);
        
        if($getProvider->provider != null)
        {
            $alert = 'El nombre del proveedor ya existe';
            $status = false;
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }

    private function validateRuc($ruc)
    {
        $alert = null;
        $status = true;
        
        $getProvider = new GetProvider();
        $getProvider->getProviderByParam('provider_ruc', $ruc, 1);
        
        if($getProvider->provider != null)
        {
            $alert = 'El ruc registrado ya existe';
            $status = false;
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }

    private function validateData($data)
    {
        $status = true;
        $messages = [
          'Tradename.required'  =>  'El nombre es requerido',
          'Ruc.required'        =>  'El RUC es requerido',
          'Address.required'    =>  'La dirección es requerida',
          'Phone.numeric'       =>  'El teléfono solo puede contener números',
          'Email.email'         =>  'El email debe estar en el formato correcto'
        ];

        $infoData = [
          'Tradename'   =>  'required',
          'Ruc'         =>  'required',
          'Address'     =>  'required',
          'Phone'       =>  'numeric',
          'Email'       =>  'email'
        ];

        try {
          $validator = Validator::make($data, $infoData, $messages);
        
          if($validator->fails())
          {
            $messages = $validator->errors()->all();
            $status = false;
          }
        }catch(\Exception $e){
          Log::info($e->getMessage());
        }

        return [
          'status'    =>  $status,
          'messages'  =>  $messages
        ];
    }
}
