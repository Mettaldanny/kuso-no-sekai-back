<?php

namespace App\Http\Controllers\Countries\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Countries\Applications\GetCountry;
use App\Http\Controllers\Countries\Controllers\CreateCountryController;
use App\Http\Controllers\Countries\Controllers\DeleteCountryController;
use App\Http\Controllers\Countries\Controllers\UpdateCountryController;

class ApiCountryController extends Controller
{
    public function store(Request $request)
    {
        $country = new CreateCountryController();
        return $country->store($request);
    }

    public function show(string $id, Request $request)
    {
        $alert = 'No se puede mostrar el país, intente nuevamente.';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getCountry = new GetCountry();

            switch($id)
            {
                case 'allCountries':
                    $getCountry->getAllCountries(2);

                    if(count($getCountry->countries) > 0)
                    {
                        $alert = 'Se ha encontrado los países.';
                        $code = 200;
                        $data = $getCountry->countries;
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
        $country = new UpdateCountryController();
        return $country->update($request, $id);
    }

    public function destroy(string $id)
    {
        $country = new DeleteCountryController();
        return $country->delete($id);
    }
}
