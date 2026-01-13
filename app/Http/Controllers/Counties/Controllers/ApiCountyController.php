<?php

namespace App\Http\Controllers\Counties\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Counties\Applications\GetCounty;
use App\Http\Controllers\Counties\Controllers\CreateCountyController;
use App\Http\Controllers\Counties\Controllers\DeleteCountyController;
use App\Http\Controllers\Counties\Controllers\UpdateCountyController;

class ApiCountyController extends Controller
{
    public function store(Request $request)
    {
        $county = new CreateCountyController();
        return $county->store($request);
    }

    public function show(string $id, Request $request)
    {
        $alert = 'No se puede mostrar el cantón, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getCounty = new GetCounty();

            switch($id)
            {
                case 'countiesByProvince':
                    $getCounty->getCountyByParam('province_id', $request->get('Province'), 2);

                    if(count($getCounty->counties) > 0)
                    {
                        $alert = 'Se ha encontrado los cantones.';
                        $code = 200;
                        $data = $getCounty->counties;
                        $status = true;
                    }
                break;
            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $code,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    public function update(Request $request, string $id)
    {
        $county = new UpdateCountyController();
        return $county->update($request, $id);
    }

    public function destroy(string $id)
    {
        $county = new DeleteCountyController();
        return $county->delete($id);
    }
}
