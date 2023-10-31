<?php

namespace App\Http\Controllers\Products\Applications;
use App\Http\Controllers\Products\Applications\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateProduct extends Product
{
    public function create()
    {
        $product = new $this->model;
        $product->product_code          = Str::upper($this->product['Code']);
        $product->product_name          = Str::upper($this->product['Name']);
        $product->product_quantity      = $this->product['Quantity'];
        $product->product_price         = $this->product['Price'];
        $product->product_weight        = $this->product['Weight'] ?? NULL;
        $product->product_height        = $this->product['Height'] ?? NULL;
        $product->product_photo         = $this->product['Photo'] ?? NULL;
        $product->status_id             = 1;
        $product->serie_id              = $this->product['Serie'];
        $product->category_id           = $this->product['Category'];

        try {
          if($product->save()){
            $this->productStatus = true;
            $this->product = $product;

          }else{
            $this->productStatus = false;
          }
        }catch(QueryException $e) {
          $this->productStatus = false;
          $this->productMessage = DatabaseErrors::handle($e);
          Log::info($this->productMessage);
        }
    }
}
