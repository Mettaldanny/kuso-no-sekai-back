<?php

namespace App\Http\Controllers\Branches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CreateBranchController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se ha podido crear la sucursal, intente nuevamente';
        $code = 500;
        $data = [];
        $status = false;
        $messages = [];

        try{
            $validate = $this->validateData($request->all());
    
            if($validate['status'] == false)
            {
                $messages = $validate['messages'];
            }else{
                $getBranch = new GetBranch();
                $getBranch->getBranchByParam('branch_name', Str::upper($request->get('Name')), 1);
    
                if($getBranch->branch != null)
                {
                    $messages [] = 'Ya existe una sucursal registrada con el nombre ingresado';
                }else{
                    $newBranch = new CreateBranch($request->all());
                    $newBranch->create();

                    if($newBranch->branchStatus == true)
                    {
                        $alert = 'Se ha creado correctamente la sucursal';
                        $code = 200;
                        $data = $newBranch->branch;
                        $status = true;
                    }else{
                        $messages [] = $newBranch->branchMessage;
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

    private function validateData($data)
    {
        $status = true;
        $messages = [];

        $customMessages = [
            'Name.required'     =>  'El nombre de la sucursal es requerido',
            'Company.required'  =>  'La compañía es requerida',
            'County.required'   =>  'El cantón es requerido'
        ];

        $infoValidate = [
            'Name'      =>  'required',
            'Company'   =>  'required',
            'County'    =>  'required',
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
