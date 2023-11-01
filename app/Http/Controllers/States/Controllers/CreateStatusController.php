<?php

namespace App\Http\Controllers\States\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Str;
use App\Http\Controllers\States\Applications\GetStatus;
use App\Http\Controllers\States\Applications\CreateStatus;

class CreateStatusController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear el estado, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{
                $getStatus = new GetStatus();
                $getStatus->getStatusByParam('status_name', Str::upper($request->get('Name')), 1);
    
                if($getStatus->status == null)
                {
                    $createStatus = new CreateStatus($request->all());
                    $createStatus->create();
    
                    if($createStatus->statusStatus == true)
                    {
                        $alert = 'Se ha creado el estado exitosamente';
                        $code = 200;
                        $data = $createStatus->status;
                        $status = true;
                    }else{
                        $messages [] = $createStatus->statusMessage;
                    }
                }else{
                    $messages [] = 'Ya existe un estado con el nombre proporcionado';
                }
            }

        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'   =>  $alert,
            'code'    =>  $code,
            'data'    =>  $data,
            'messages'=>  $messages,
            'status'  =>  $status
        ];
    }

    private static function validateData($data)
    {
        $status = true;
        $messages = [];

        $customMessages = [
            'Name.required'     =>  'El nombre del estado es requerido',            
        ];

        $rules = [
            'Name'  =>  'required'
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if($validator->fails())
        {
            $messages = $validator->errors->all();
            $status = false;
        }

        return [
            'status'    =>  $status,
            'messages'  =>  $messages
        ];
    }
}
