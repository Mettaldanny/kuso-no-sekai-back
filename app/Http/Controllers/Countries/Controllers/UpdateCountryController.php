<?php

namespace App\Http\Controllers\Countries\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Countries\Applications\GetCountry;
use App\Http\Controllers\Countries\Applications\UpdateCountry;

class UpdateCountryController extends Controller
{
    public function update(Request $request, $id)
    {
        $alert = 'No se ha podido actualizar el país, intente nuevamente.';
        $code  = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $getCountry = new GetCountry();
                $getCountry->getCountryByParam('country_name', $request->get('Name'), 1);
    
                if($getCountry->country != null && $getCountry->country->country_id != $id)
                {
                    $alert = 'No se puede actualizar por que el nombre ingresado ya existe';
                }else{
    
                    $updateCountry = new UpdateCountry([
                        'country_name'      =>  $request->get('Name'),
                        'country_code'      =>  $request->get('Code'),
                        'country_currency'  =>  $request->get('Currency')
                    ]);
    
                    $updateCountry->update($id);
    
                    if($updateCountry->countryStatus == true)
                    {
                        $alert = 'Se ha actualizado correctamente el país.';
                        $code = 200;
                        $data = $updateCountry->country;
                        $status = true;
                    }else{
                        $messages [] = $updateCountry->countryMessage;
                    }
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
        $messages = [];
        $status = true;

        $customMessages = [
            'Name.required'      =>  'El nombre del país es requerido.',
            'Currency.required'  =>  'La moneda del país es requerida.'
        ];

        $rules = [
            'Name'      =>  'required',
            'Currency'  =>  'required' 
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if($validator->fails())
        {
            $messages = $validator->errors()->all();
            $status = false;
        }

        return [
            'messages'      =>  $messages,
            'status'        =>  $status
        ];
    }
}
