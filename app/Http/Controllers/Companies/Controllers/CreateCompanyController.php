<?php

namespace App\Http\Controllers\Companies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Str;
use App\Http\Controllers\Companies\Applications\GetCompany;
use App\Http\Controllers\Companies\Applications\CreateCompany;

class CreateCompanyController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear la compañía, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try {
            $validate = self::validateData($request->all());
    
            if($validate['status'] == false)
            {
                $messages = $validate['messages'];
            }else{
                $getCompany = new GetCompany();
                $getCompany->getCompanyByParam('ruc', $request->get('ruc'), 1);
    
                if($getCompany->company != null)
                {
                    $messages [] = 'Ya existe una compañia registrada con el RUC ingresado';
                }else{
                    
                    $newCompany = new CreateCompany($dataCreate);
                    $newCompany->create();
    
                    if($newCompany->companyStatus == true)
                    {
                        $alert = 'Se ha creado exitosamente la compañia';
                        $code = 200;
                        $data = $newCompany->company;
                        $status = true;
                    }else{
                        $messages [] = $newCompany->companyMessage;
                    }
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'         =>  $alert,
            'code'          =>  $code,
            'data'          =>  $data,
            'messages'      =>  $messages,
            'status'        =>  $status,
        ];
    }

    private static function validateData($data)
    {
        $status = true;
        $messages = [];

        $customMessages = [
            'Name.required'             =>  'El nombre de la compañía es requerido',
            'Name.max'                  =>  'El nombre de la compañía debe contener máximo 100 caracteres',
            'Social_Reason.required'    =>  'La razón social es requerida',
            'Social_Reason.max'         =>  'La razón social debe contener máximo 100 caracteres',
            'Ruc.required'              =>  'El RUC es requerido',
            'Ruc.numeric'               =>  'El RUC debe ser escrito solamente con números',
        ];

        $infoValidate = [
            'Name'          =>  'required|max:100',
            'Social_Reason' =>  'required|max:100',
            'Ruc'           =>  'required|numeric'
        ];

        $validate = Validator::make($data, $infoValidate, $customMessages);

        if($validate->fails()){
            $messages = $validate->errors()->all();
            $status = false;
        }

        return [
            'messages'      =>  $messages,
            'status'        =>  $status
        ];
    }
}
