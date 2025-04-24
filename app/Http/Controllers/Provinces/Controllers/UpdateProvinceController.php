<?php

namespace App\Http\Controllers\Provinces\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Http\Controllers\Provinces\Applications\GetProvince;
use App\Http\Controllers\Provinces\Applications\UpdateProvince;

class UpdateProvinceController extends Controller
{
    public function update(Request $request, $id)
    {
        $alert = 'No se ha podido crear la provincia, intente nuevamente';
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

                $getProvince = new GetProvince($country);
                $getProvince->getProvinceByParams('country_id', $request->get('Country'), 'province_name', $request->get('Name'), 1);

                if($getProvince->province != null && $getProvince->province->province_id != $id)
                {
                    $alert = 'No se puede modificar, ya existe una provincia con el nombre ingresado en el país seleccionado';
                }else{

                    $updateProvince = new UpdateProvince([
                        'country_id'        =>  $request->get('Country'),
                        'province_name'     =>  $request->get('Name'),
                        'province_code'     =>  $request->get('Code')
                    ]);

                    $updateProvince->update($id);

                    if($updateProvince->provinceStatus == true)
                    {
                        $alert = 'Se ha actualizado correctamente la provincia.';
                        $code = 200;
                        $status = true;
                    }else{
                        $messages [] = $createProvince->provinceMessage;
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
            'Country'   =>  'required',
            'Name'      =>  'required',
        ];

        $customMessages = [
            'Country.required'  =>  'El país es requerido',
            'Name.required'     =>  'El nombre es requerido',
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
