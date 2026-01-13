<?php

namespace App\Http\Controllers\Brands\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Brands\Applications\GetBrand;
use App\Http\Controllers\Brands\Applications\DeleteBrand;

class DeleteBrandController extends Controller
{
    public function delete($id)
    {
        $alert = "No se ha podido eliminar la marca, intente nuevamente.";
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getBrand = new GetBrand();
            $getBrand->getBrandOfProductByParam('brands.brand_id', $id, 1);

            if($getBrand->brand != null)
            {
                $alert = "No se puede eliminar, hay productos registrados con la marca a eliminar.";
            }else{
                $deleteBrand = new DeleteBrand($id);
                $deleteBrand->delete($id);

                if($deleteBrand->brandStatus == true)
                {
                    $alert = "Se ha eliminado correctamente la marca.";
                    $status = true;
                }else{
                    $messages [] = "No existe el registro para eliminar.";
                }
            }
        }catch (\Exception $e){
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
}
