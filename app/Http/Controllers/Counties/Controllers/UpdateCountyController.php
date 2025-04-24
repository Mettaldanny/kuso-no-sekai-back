<?php

namespace App\Http\Controllers\Counties\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Counties\Applications\GetCounty;
use App\Http\Controllers\Counties\Applications\UpdateCounty;

class UpdateCountyController extends Controller
{
    public function update(Request $request, $id)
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
                $getCounty->getCountyByParams('province_id', $request->get('Province'), 'county_name', $request->get('Name'), 1);

                if($getCounty->county != null && $getCounty->county->county_id != $id)
                {
                    $alert = 'No se puede modificar, ya existe un cantón con el nombre ingresado en la provincia seleccionada.';
                }else{

                    $updateCounty = new UpdateCounty([
                        'province_id'   =>  $request->get('Province'),
                        'county_name'   =>  $request->get('Name'),
                        'county_code'   =>  $request->get('Code')
                    ]);

                    $updateCounty->update($id);

                    if($updateCounty->countyStatus == true)
                    {
                        $alert = 'Se ha actualizado correctamente el cantón.';
                        $status = true;
                    }else{
                        $messages [] = $updateCounty->countyMessage;
                    }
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
