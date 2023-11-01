<?php

namespace App\Http\Controllers\Supplies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Supplies\Applications\UpdateSupply;
use App\Http\Controllers\Supplies\Applications\GetSupply;
use Validator;
use Log;

class UpdateSupplyController extends Controller
{
    public function update($id, Request $request)
    {
        $alert = 'No se ha podido crear el insumo, intente nuevamente';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try {

            $validator = $this->validateData($request->all());
  
            if($validator['status'] == false)
            {
              $messages = $validator['messages'];
            }else{
                
                $getSupply = new GetSupply();
                $getSupply->getSupplyByParam('supply_id', $id, 1);
    
                $name = $this->validateName($id, $getSupply->supply->supply_name, Str::upper($request->get('Name')));
                $code = $this->validateCode($id, $getSupply->supply->supply_code, Str::upper($request->get('Code')));
    
                if($name['status'] == true && $code['status'] == true)
                {
                    $updateData = [
                        'supply_name'       =>  Str::upper($request->get('Name')),
                        'supply_code'       =>  Str::upper($request->get('Code')),
                        'supply_quantity'   =>  $request->get('Quantity'),
                        'supply_unit_price' =>  $request->get('Unit_Price'),
                        'supply_status'     =>  $request->get('Status')
                    ];
        
                    $updateSupply = new UpdateSupply($updateData);
                    $updateSupply->update($id);
        
                    if($updateSupply->supplyStatus == true)
                    {
                        $alert = 'Se ha actualizado correctamente el insumo';
                        $code = 200;
                        $data = $updateSupply->supply;
                        $status = true;
                    }else{
                        $messages = [$updateSupply->supplyMessage];
                    }
                }else{
                    $messages = [$name['alert'], $code['alert']];
                }
            }

        }catch(\Exception $e){

            Log::info($e->getMessage());
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function validateData($data)
    {
        $status = true;
        $messages = [
          'Name.required'       =>  'El nombre es requerido',
          'Code.required'       =>  'El código del insumo es requerido',
          'Quantity.required'   =>  'La cantidad es requerida',
          'Status.required'     =>  'El estado es requerido',
          'Unit_Price.requried' =>  'El precio es requerido'
        ];

        $infoData = [
          'Name'      =>  'required',
          'Code'      =>  'required',
          'Quantity'  =>  'required',
          'Status'    =>  'requried',
          'Unit_Price'=>  'required'
        ];

        try {
          $validator = Validator::make($data, $infoData, $messages);

          if($validator->fails())
          {
            $messages = $validator->errors()->all();
            $status = false;
          }
        }catch(\Exception $e){
          Log::info($e->getMessage());
        }

        return [
          'status'    =>  $status,
          'messages'  =>  $messages
        ];
    }

    private function validateName($id, $name1, $name2)
    {
        $status = true;
        $alert = null;
        $getSupply = new GetSupply();
        
        if(Str::upper($name1) != $name2)
        {
            $getSupply->getSupplyByParam('supply_name', $name2, 1);
            
            if($getSupply->supply != null && $getSupply->supply->supply_id != $id)
            {
                $alert = 'Ya existe un insumo con el nombre proporcionado';
                $status = false;
            }
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }

    private function validateCode($id, $code1, $code2)
    {
        $status = true;
        $alert = null;
        $getSupply = new GetSupply();
        
        if(Str::upper($code1) != $code2)
        {
            $getSupply->getSupplyByParam('supply_name', $code2, 1);
            
            if($getSupply->supply != null && $getSupply->supply->supply_id != $id)
            {
                $alert = 'Ya existe un insumo con el código proporcionado';
                $status = false;
            }
        }

        return [
            'alert'     =>  $alert,
            'status'    =>  $status
        ];
    }
}
