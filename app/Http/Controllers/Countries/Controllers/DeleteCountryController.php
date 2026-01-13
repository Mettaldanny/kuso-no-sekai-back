<?php

namespace App\Http\Controllers\Countries\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Countries\Applications\DeleteCountry;
use App\Http\Controllers\Provinces\Applications\GetProvince;

class DeleteCountryController extends Controller
{
    public function delete($id)
    {
        $alert = "No se puede eliminar el país, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getProvince = new getProvince();
            $getProvince->getProvinceByParam('country_id', $id, 2);

            if(count($getProvince->provinces) > 0)
            {
                $messages [] = "Existen provincias vinculadas al país.";
            }else{

                $deleteCountry = new DeleteCountry();
                $deleteCountry->delete($id);

                if($deleteCountry->countryStatus == true)
                {
                    $alert = "Se ha eliminado correctamente el país.";
                    $status = true;
                }else{
                    $messages [] = $deleteCountry->countryMessage;
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
            $messages [] = $e->getMessage();
        }

        return [
            'alert'     =>  $alert,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }
}
