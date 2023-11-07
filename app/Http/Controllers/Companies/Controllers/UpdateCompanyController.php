<?php

namespace App\Http\Controllers\Companies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Str;
use App\Http\Controllers\Companies\Applications\GetCompany;
use App\Http\Controllers\Companies\Applications\UpdateCompany;

class UpdateCompanyController extends Controller
{
    public function update(Request $request, $id)
    {
        $alert = 'No se ha podido actualizar la compañía, intente nuevamente';
        $data = [];
        $code = 500;
        $messages = [];
        $status = false;

        try{
            $validate = self::validateData($request->all());
    
            if($validate['status'] == false)
            {
                $messages = $validate['messages'];
            }else{    

                $validateCompany = self::validateCompany(Str::upper($request->get('Name')), $request->get('Ruc'), Str::upper($request->get('Social_Reason')), $id);

                if($validateCompany['status'] == true)
                {
                    $updateData = [
                        'name'          =>  Str::upper($request->get('Name')),
                        'social_reason' =>  Str::upper($request->get('Social_Reason')),
                        'ruc'           =>  $request->get('Ruc'),
                        'address'       =>  Str::upper($request->get('Address')) ?? null,
                        'status_id'     =>  $request->get('Status')
                    ];
        
                    $updateCompany = new UpdateCompany($updateData);
                    $updateCompany->update($id);
        
                    if($updateCompany->companyStatus == true)
                    {
                        $alert = 'Se ha actualizado exitosamente la compañía';
                        $code = 200;
                        $data = $updateCompany->company;
                        $status = true;
                    }else{
                        $messages [] = $updateCompany->companyMessage;
                    }
                }else{
                    $messages = $validateCompany['messages'];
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
            'Email.email'               =>  'El email de la compañía debe estar escrito en un formato de correo electrónico válido',
            'Status.required'           =>  'El estado de la compañía es requerido',
            'County.required'           =>  'El canton es requerido',
        ];

        $rules = [
            'Name'          =>  'required|max:100',
            'Social_Reason' =>  'required|max:100',
            'Ruc'           =>  'required|numeric',
            'Email'         =>  'email',
            'Status'        =>  'required',
            'County'        =>  'required',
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

    private static function validateCompany($name, $ruc, $social_reason, $id)
    {
        $messages = [];
        $status = true;

        $getCompany = new GetCompany();
        $getCompany->getCompanyByParam('company_id', $id, 1);

        if($getCompany->company->name !== $name)
        {
            $messages [] = 'El nombre de la compañía ya está siendo utilizada';
        }

        if($getCompany->company->ruc === $ruc)
        {
            $messages [] = 'El ruc ingresado ya se encuentra utilizado por otra compañía';
        }

        if($getCompany->company->social_reason === $social_reason)
        {
            $messages [] = 'La razón social ingresada ya se encuentra utilizada por otra compañía';
        }

        if(count($messages) > 0)
        {
            $status = false;
        }

        return [
            'status'    =>  $status,
            'messages'  =>  $messages
        ];
    }
}
