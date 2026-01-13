<?php

namespace App\Http\Controllers\Products\Applications;

use Illuminate\Support\Str;
use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Products\Applications\Product;

class CreateProduct extends Product
{
    public function create()
    {
        $product = new $this->model;
        $product->product_code          = Str::upper($this->product['Code']);
        $product->product_name          = Str::upper($this->product['Name']);
        $product->product_quantity      = 0;
        $product->product_price         = $this->product['Price'];
        $product->product_photo         = $this->product['Photo'] ?? NULL;
        $product->category_id           = $this->product['Category'];
        $product->brand_id              = $this->product['Brand'];
        $product->status_id             = 1;

        try{
            if($product->save())
            {
                $this->product = $product;
                $this->productStatus = true;
            }else{
                $this->productMessage = "Error al guardar el registro en la base de datos.";
            }
        }catch(\QueryException $e){
            \Log::info($e);
            $this->productMessage = DatabaseErrors::handle($e);
        }
    }
}