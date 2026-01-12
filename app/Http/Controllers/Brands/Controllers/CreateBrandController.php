<?php

namespace App\Http\Controllers\Brands\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Brands\Applications\GetBrand;
use App\Http\Controllers\Brands\Applications\CreateBrand;

class CreateBrandController extends Controller
{
    public function store(Request $request)
    {
        $alert = "No se ha podido crear la marca, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $getBrand = new GetBrand();
                $getBrand->getBrandByParam('brand_name', $request->get('Name'), 1);
    
                if($getBrand->brand == null)
                {
                    $createBrand = new CreateBrand($request->all());
                    $createBrand->create();

                    if($createBrand->brandStatus == true)
                    {
                        $alert = "Se ha creado correctamente la marca.";
                        $data = $createBrand->brand;
                        $status = true;
                    }else{
                        $messages [] = $createBrand->brandMessages;
                    }
                }else{
                    $alert = "No se puede crear, ya existe una marca registrada con el nombre ingresado.";
                }
            }
            
        }catch(\Exception $e){
            \Log::info($e);
            $alert = $e->getMessage();
        }

        return [
            'alert'     =>  $alert,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    private function validateData($data)
    {
        $messages = [];
        $status = true;

        $rules = [
            'Name'      =>  'required',
            'Status'    =>  'required'
        ];

        $customMessages = [
            'Name.required'     =>  'El nombre de la marca es requerido.',
            'Status.required'   =>  'El estado es requerido'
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
