<?php

namespace App\Http\Controllers\Supplies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Supplies\Controllers\CreateSupplyController;
use App\Http\Controllers\Supplies\Applications\GetSupply;
use App\Http\Controllers\Supplies\Controllers\UpdateSupplyController;

class ApiSupplyController extends Controller
{
    public function index()
    {
        $alert = 'No se ha podido mostrar la información de los insumos';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getSupply = new GetSupply();
            $getSupply->getAllSupplies();
            if(count($getSupply->supplies) > 0)
            {
                $alert = 'Se ha encontrado la información de los insumos';
                $code = 200;
                $data = $getSupply->supplies;
                $status = true;
            }
        }catch(\Exception $e){
            Log::warning($e->getMessage());
        }
              
        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function store(Request $request)
    {
        $supply = new CreateSupplyController();
        return $supply->store($request);
    }

    public function show($id, Request $request)
    {
        $alert = 'No se ha podido mostrar la información de los insumos';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getSupply = new GetSupply();
            
            switch($id)
            {
                case 'allSuppliesByStatus':

                    $getSupply->getSupplyByParam('status_id', 1, 2);

                    if(count($getSupply->supplies) > 0)
                    {
                        $alert = 'Se ha encontrado la información de los insumos';
                        $code = 200;
                        $data = $getSupply->supplies;
                        $status = true;
                    }
                break;
            }

        }catch(\Exception $e){
            Log::warning($e->getMessage());
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $updateSupply = new UpdateSupplyController();
        return $updateSupply->update($id, $request);
    }

    public function destroy($id)
    {
        //
    }
}
