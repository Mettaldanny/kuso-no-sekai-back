<?php

namespace App\Http\Controllers\Counties\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Counties\Applications\GetCounty;
use App\Http\Controllers\Counties\Applications\CreateCounty;

class CreateCountyController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el cantón, intente nuevamente.';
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

                $getCounty = new GetCounty();
                $getCounty->getCountyByParams('p.province_id', $request->get('Province'), 'county_name', $request->get('Name'), 1);

                if($getCounty->county == null)
                {
                    $createCounty = new CreateCounty($request->all());

                    $createCounty->create();

                    if($createCounty->countyStatus == true)
                    {
                        $alert = 'Se ha creado correctamente el cantón.';
                        $status = true;
                    }else{
                        $messages [] = $createCounty->countyMessage;
                    }
                }else{
                    $alert = 'Ya existe el cantón con el nombre ingresado para la provincia seleccionada.';
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
            $messages [] = $e->getMessage();
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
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
            'Province'  =>  'required'
        ];

        $customMessages = [
            'Name.required'         =>  'El nombre es requerido.',
            'Province.required'     =>  'La provincia es requerida.'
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
