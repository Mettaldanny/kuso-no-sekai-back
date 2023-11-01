<?php

namespace App\Http\Controllers\Providers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Log;
use App\Http\Controllers\Providers\Applications\GetProvider;
use App\Http\Controllers\Providers\Controllers\CreateProviderController;
use App\Http\Controllers\Providers\Controllers\UpdateProviderController;

class ApiProviderController extends Controller
{
    public function index()
    {
        $alert = 'No se ha podido mostrar los proveedores, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        $getProvider = new GetProvider();
        $getProvider->getAllProviders(2);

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
        $provider = new CreateProviderController();
        return $provider->store($request);
    }

    public function show($id)
    {
        $alert = 'No se ha podido mostrar los proveedores, intente nuevamente';
        $code = 500;
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getProvider = new GetProvider();

            switch($id)
            {
                case 'providersByStatus':

                    $getProvider->getProviderByParam('status_id', 1, 2);

                    if(count($getProvider->providers) > 0)
                    {
                        $alert = 'Se ha encontrado los proveedores';
                        $code = 200;
                        $data = $getProvider->providers;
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

    public function update(Request $request, $id)
    {
        $provider = new UpdateProviderController();
        return $provider->update($id, $request);
    }

}
