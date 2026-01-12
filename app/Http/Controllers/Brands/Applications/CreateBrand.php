<?php

namespace App\Http\Controllers\Brands;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Brands\Applications\Brand;

class CreateBrand extends Brand
{
    public function create()
    {
        $brand = new $this->model;
        $brand->brand_name          =   $this->brand['Name'];
        $brand->status_id           =   $this->brand['Status'];

        try{

            if($brand->save())
            {
                $this->brand = $brand;
                $this->brandStatus = true;
            }else{
                $this->brandMessage = "Error de base de datos al guardar el registro de la marca.";
            }
        }catch(\QueryException $e){
            \Log::info($e);
            $this->brandMessage = DatabaseErrors::handle($e);
        }
    }
}