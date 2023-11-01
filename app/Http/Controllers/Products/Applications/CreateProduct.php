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
        $product->code          = Str::upper($this->product['Code']);
        $product->name          = Str::upper($this->product['Name']);
        $product->quantity      = $this->product['Quantity'];
        $product->price         = $this->product['Price'];
        $product->weight        = $this->product['Weight'] ?? NULL;
        $product->height        = $this->product['Height'] ?? NULL;
        $product->photo         = $this->product['Photo'] ?? NULL;
        $product->status_id     = 1;
        $product->category_id   = $this->product['Category'];
        $product->company_id    = $this->product['Company'];

        try {
          if($product->save()){
            $this->productStatus = true;
            $this->product = $product;

          }
        }catch(QueryException $e) {
          $this->productMessage = DatabaseErrors::handle($e);
          Log::info($this->productMessage);
        }
    }
}
