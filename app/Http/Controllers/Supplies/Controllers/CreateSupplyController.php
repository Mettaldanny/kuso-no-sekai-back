<?php

namespace App\Http\Controllers\Supplies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Supplies\Applications\CreateSupply;
use App\Http\Controllers\Supplies\Applications\GetSupply;
use Validator;
use Log;

class CreateSupplyController extends Controller
{
    public function store(Request $request)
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
          $getSupply->getSupplyByParam('supply_name', $request->get('Name'), 1);

          $supplyName = $getSupply->supply;

          $getSupply->getSupplyByParam('supply_code', $request->get('Code'), 1);
          $supplyCode = $getSupply->supply;
  
          if($supplyName == null && $supplyCode == null)
          {
            $createSupply = new CreateSupply($request->all());
            $createSupply->create();
  
            if($createSupply->supplyStatus == true)
            {
              $alert = 'Se ha creado exitosamente el insumo';
              $code = 200;
              $data = $createSupply->supply;
              $status = true;
            }else{
              $messages [] = $createSupply->supplyMessage;
            }
          }else{
            $messages [] = 'Ya existe un insumo creado con el nombre o código proporcionado';
          }
        }
      }catch(\Exception $e){
        Log::warning($e->getMessage());
      }

      return [
        'alert'   =>  $alert,
        'code'    =>  $code,
        'status'  =>  $status,
        'messages'=>  $messages,
        'data'    =>  $data
      ];
    }

    public function validateData($data)
    {
      $status = true;
      $messages = [
        'Name.required'       =>  'El nombre es requerido',
        'Code.required'       =>  'El código del insumo es requerido',
        'Quantity.required'   =>  'La cantidad es requerida',
        'Unit_Price.requried' =>  'El precio es requerido'
      ];

      $infoData = [
        'Name'      =>  'required',
        'Code'      =>  'required',
        'Quantity'  =>  'required',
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
