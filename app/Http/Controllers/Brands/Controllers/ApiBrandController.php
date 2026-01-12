<?php

namespace App\Http\Controllers\Brands\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Brands\Applications\GetBrand;
use App\Http\Controllers\Brands\Controllers\CreateBrandController;
use App\Http\Controllers\Brands\Controllers\DeleteBrandController;
use App\Http\Controllers\Brands\Controllers\UpdateBrandController;

class ApiBrandController extends Controller
{
    public function store(Request $request)
    {
        $brand = new CreateBrandController();
        return $brand->create($request);
    }

    public function show(string $id, Request $request)
    {
        $alert = "No se ha podido mostrar las marcas, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{
            $getBrand = new GetBrand();
            
            switch($id)
            {
                case 'allBrands':
                    $getBrand->getAllBrands(2);

                    if(count($getBrand->brands) > 0)
                    {
                        $alert = "Se ha encontrado las marcas.";
                        $data = $getBrand->brands;
                        $status = true;
                    }
                break;
            }
        }catch(\Exception $e){
            \Log::info($e);
            $alert = $e->getMessage();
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
        $brand = new UpdateBrandController();
        return $brand->update($request, $id);
    }

    public function destroy(string $id)
    {
        $brand = new DeleteBrandController();
        return $brand->delete($id);
    }
}
