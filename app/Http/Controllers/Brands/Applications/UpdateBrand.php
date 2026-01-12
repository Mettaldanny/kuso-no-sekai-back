<?php

namespace App\Http\Controllers\Brands;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Brands\Applications\Brand;

class UpdateBrand extends Brand
{
    public function update($id)
    {
        $this->initConsult(['brand_id']);
        $this->sql->where('brand_id', $id);
        
        try{
            if ($this->sql->update($this->brand))
            {
                $this->brandStatus = true;
            }else{
                $this->brandMessage = "No existe cambios que realizar en la marca.";
            }
        }catch(QueryException $e){

            $this->brandMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}