<?php

namespace App\Http\Controllers\Companies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeleteCompanyController extends Controller
{
    public function delete($id)
    {
        $alert = "No se ha podido eliminar la compañía, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getBranch = new GetBranch();
            $getBranch->getBranchByParam('company_id', $id, 2);

            if(count($getBranch->branches) > 0)
            {
                $messages [] = "Existen sucursales vinculadas a la compañía.";
            }else{
                $deleteCompany = new DeleteCompany();
                $deleteCompany->delete($id);

                if($deleteCompany->companyStatus == true)
                {
                    $alert = "Se ha eliminado correctamente la compañía.";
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
