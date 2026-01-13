<?php

namespace App\Http\Controllers\Counties\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Branches\Applications\GetBranch;
use App\Http\Controllers\Counties\Applications\DeleteCounty;

class DeleteCountyController extends Controller
{
    public function delete($id)
    {
        $alert = "No se ha podido eliminar el cantón, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getBranch = new GetBranch();
            $getBranch->getBranchByParam('county_id', $id, 2);

            if(count($getBranch->branches) > 0)
            {
                $messages [] = "Existen sucursales vinculadas al cantón.";
            }else{

                $deleteCounty = new DeleteCounty();
                $deleteCounty->delete($id);

                if($deleteCounty->countyStatus == true)
                {
                    $alert = "Se ha eliminado correctamente el cantón.";
                    $status = true;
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
