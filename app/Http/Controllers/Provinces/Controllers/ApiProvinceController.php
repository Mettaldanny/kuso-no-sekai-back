<?php

namespace App\Http\Controllers\Provinces\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Provinces\Applications\GetProvince;
use App\Http\Controllers\Provinces\Controllers\CreateProvinceController;
use App\Http\Controllers\Provinces\Controllers\UpdateProvinceController;

class ApiProvinceController extends Controller
{
    public function store(Request $request)
    {
        $province = new CreateProvinceController();
        return $province->store($request);
    }

    public function show(string $id)
    {
        $alert = 'No se puede mostrar la provincia, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getProvince = new GetProvince();

            switch($id)
            {
                case 'provincesByCountry':
                    $getProvince->getProvinceByParam('country_id', $request->get('Country'), 2);

                    if(count($getProvince->provinces) > 0)
                    {
                        $alert = 'Se ha encontrado las provincias.';
                        $code = 200;
                        $data = $getProvince->provinces;
                        $status = true;
                    }
                break;
            }
        }catch(\Exception $e){
            \log::info($e);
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
        $province = new UpdateProvinceController();
        return $province->update($request, $id);
    }
}
