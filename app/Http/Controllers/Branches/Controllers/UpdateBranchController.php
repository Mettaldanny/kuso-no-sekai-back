<?php

namespace App\Http\Controllers\Branches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Str;
use App\Http\Controllers\Branches\Applications\UpdateBranch;
use App\Http\Controllers\Branches\Applications\GetBranch;

class UpdateBranchController extends Controller
{
    public function update(Request $request, $id)
    {
        $alert = 'No se ha podido actualizar la sucursal, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $validate = self::validateData($request->all());
    
            if($validate['status'] == false)
            {
                $messages = $validate['messages'];
            }else{

                $validateName = self::validateName(Str::upper($request->get('Name')), $id);

                if($validateName == true)
                {
                    $dataUpdate = [
                        'name'          =>  Str::upper($request->get('Name')),
                        'address'       =>  Str::upper($request->get('Address')),
                        'latitude'      =>  $request->get('Latitude'),
                        'longitude'     =>  $request->get('Longitude'),
                        'postal_code'   =>  $request->get('Postal_Code'),
                        'company_id'    =>  $request->get('Company'),
                        'status_id'     =>  $request->get('Status'),
                        'county_id'     =>  $request->get('County')
                    ];
        
                    $updateBranch = new UpdateBranch($dataUpdate);
                    $updateBranch->update($id);
    
                    if($updateBranch->branchStatus == true)
                    {
                        $alert = 'Se ha actualizado exitosamente la sucursal';
                        $code = 200;
                        $data = $updateBranch->branch;
                        $status = true;
                    }else{
                        $messages [] = $updateBranch->branchMessage;
                    }
                }else{
                    $messages [] = 'El nombre registrado ya existe en otra sucursal';
                }
    
            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status,
        ];
    }

    private function validateData($data)
    {
        $status = true;
        $messages = [];

        $customMessages = [
            'Name.required'     =>  'El nombre de la sucursal es requerido',
            'Name.max'          =>  'El nombre de la sucursal debe contener máximo 100 caracteres',
            'Status.required'   =>  'El estado de la sucursal es requerido',
            'Company.required'  =>  'La compañía es requerida',
            'County.required'   =>  'El cantón de la sucursal es requerido'
        ];

        $rules = [
            'Name'      =>  'required|max:100',
            'Status'    =>  'required',
            'Company'   =>  'required',
            'County'    =>  'required'
        ];

        $validate = Validator::make($data, $rules, $customMessages);

        if($validate->fails()){
            $messages = $validate->errors()->all();
            $status = false;
        }

        return [
            'messages'      =>  $messages,
            'status'        =>  $status
        ];
    }

    private static function validateName ($name, $id)
    {
        $status = false;
        $getBranch = new GetBranch();
        $getBranch->getBranchByParam('branch_id', $id, 1);

        if($getBranch->branch->branch_name === $name)
        {
            $status = true;
        }

        return $status;
    }
}
