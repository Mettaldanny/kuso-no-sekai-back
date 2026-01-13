<?php

namespace App\Http\Controllers\Companies\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Companies\Applications\GetCompany;
use App\Http\Controllers\Companies\Controllers\CreateCompanyController;
use App\Http\Controllers\Companies\Controllers\DeleteCompanyController;
use App\Http\Controllers\Companies\Controllers\UpdateCompanyController;

class ApiCompanyController extends Controller
{
    public function store(Request $request)
    {
        $company = new CreateCompanyController();
        return $company->store($request);
    }

    public function show(string $id, Request $request)
    {
        $alert = "No se ha podido mostrar la información de las compañías, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getCompany = new GetCompany();

            switch($id)
            {
                case 'allCompanies':

                    $getCompany->getAllCompanies(2);

                    if(count($getCompany->companies) > 0)
                    {
                        $alert = "Se ha encontrado las compañías.";
                        $data = $getCompany->companies;
                        $status = true;
                    }
                break;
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

    public function update(Request $request, string $id)
    {
        $company = new UpdateCompanyController();
        return $company->update($id, $request);
    }

    public function destroy(string $id)
    {
        $company = new DeleteCompanyController();
        return $company->delete($id);
    }
}
