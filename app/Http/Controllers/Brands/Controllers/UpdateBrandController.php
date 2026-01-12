<?php

namespace App\Http\Controllers\Brands\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Brands\Applications\GetBrand;
use App\Http\Controllers\Brands\Applications\UpdateBrand;

class UpdateBrandController extends Controller
{
    public function update (Request $request, $id)
    {
        $alert = "No se puede editar, intente nuevamente.";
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

                if($getBrand->brand == null || $getBrand->brand->brand_id == $id )
                {
                    $updateBrand = new UpdateBrand([
                        'brand_name'    =>  $request->get('Name'),
                        'status_id'     =>  $request->get('Status')
                    ]);

                    $updateBrand->update($id);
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
