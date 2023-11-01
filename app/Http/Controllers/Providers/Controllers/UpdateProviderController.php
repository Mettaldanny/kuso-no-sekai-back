<?php

namespace App\Http\Controllers\Providers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Log;
use App\Http\Controllers\Providers\Applications\UpdateProvider;
use App\Http\Controllers\Providers\Applications\GetProvider;

class UpdateProviderController extends Controller
{
    public function update($id, Request $request)
    {
        $alert = 'No se ha podido crear el proveedor, intente nuevamente';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try {

            $validator = $this->validateData($request->all());
  
            if($validator['status'] == false)
            {
              $messages = $validator['messages'];
            }else{
                
                $getProvider = new GetProvider();
                $getProvider->getProviderByParam('provider_id', $id, 1);
    
                $name = $this->validateName($id, $getProvider->provider->provider_name, Str::upper($request->get('Name')));
                $code = $this->validateCode($id, $getProvider->provider->provider_code, Str::upper($request->get('Code')));
    
                if($name['status'] == true && $code['status'] == true)
                {
                    $updateData = [
                        'provider_tradename'        =>  Str::upper($request->get('Tradename')),
                        'provider_description'      =>  Str::upper($request->get('Description')),
                        'provider_ruc'              =>  $request->get('Ruc'),
                        'provider_address'          =>  Str::upper($request->get('Address')),
                        'provider_social_reason'    =>  $request->get('Social_Reason'),
                        'provider_email'            =>  Str::lower($request->get('Email')),
                        'provider_phone'            =>  $request->get('Phone'),
                        'provider_status'           =>  $request->get('Status')
                    ];
        
                    $updateProvider = new UpdateProvider($updateData);
                    $updateProvider->update($id);
        
                    if($updateProvider->providerStatus == true)
                    {
                        $alert = 'Se ha actualizado correctamente el proveedor';
                        $code = 200;
                        $data = $updateProvider->provider;
                        $status = true;
                    }else{
                        $messages = [$updateProvider->providerMessage];
                    }
                }else{
                    $messages = [$name['alert'], $code['alert']];
                }
            }

        }catch(\Exception $e){

            Log::info($e->getMessage());
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function validateData($data)
    {
        $status = true;
        $messages = [
            'Tradename.required'    =>  'El nombre es requerido',
            'Ruc.required'          =>  'El RUC es requerido',
            'Address.required'      =>  'La dirección es requerida',
            'Phone.numeric'         =>  'El teléfono solo puede contener números',
            'Email.email'           =>  'El email debe estar en el formato correcto',
            'Status.required'       =>  'El estado es requerido'
          ];
  
          $infoData = [
            'Tradename' =>  'required',
            'Ruc'       =>  'required',
            'Address'   =>  'required',
            'Phone'     =>  'numeric',
            'Email'     =>  'email',
            'Status'    =>  'required'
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

    private function validateSocialReason($id, $name1, $name2)
    {
        $status = true;
        $alert = null;
        $getProvider = new GetProvider();
        
        if($name1 != $name2)
        {
            $getProvider->getProviderByParam('provider_social_reason', $name2, 1);
            
            if($getProvider->provider != null && $getProvider->provider->provider_id != $id)
            {
                $alert = 'Ya existe un insumo con la razón social proporcionada';
                $status = false;
            }
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }

    private function validateRuc($id, $ruc1, $ruc2)
    {
        $status = true;
        $alert = null;
        $getProvider = new GetProvider();
        
        if($ruc1 != $ruc2)
        {
            $getProvider->getProviderByParam('provider_ruc', $ruc2, 1);
            
            if($getProvider->provider != null && $getProvider->provider->provider_id != $id)
            {
                $alert = 'Ya existe un proveedor con el ruc proporcionado';
                $status = false;
            }
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }
}
