<?php

namespace App\Http\Controllers\Countries\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Str;
use Validator;
use App\Http\Controllers\Countries\Applications\GetCountry;
use App\Http\Controllers\Countries\Applications\CreateCountry;

class CreateCountryController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el país, intente nuevamente';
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

                $getCountry = new GetCountry();
                $getCountry->getCountryByParam('country_name', Str::upper($request->get('Name')), 1);

                if($getCountry->country != null)
                {
                    $alert = 'Ya existe un país con el nombre ingresado';
                }else{

                    $createCountry = new CreateCountry($request->all());
                    $createCountry->create();

                    if($createCountry->countryStatus == true)
                    {
                        $code = 200;
                        $data = $createCountry->country;
                        $status = true;
                    }else{
                        $messages [] = $createCountry->countryMessages;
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
