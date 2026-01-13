<?php

namespace App\Http\Controllers\Brands;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Brands\Applications\Brand;

class DeleteBrand extends Brand
{
    public function delete($id)
    {
        $this->initConsult(['brand_id']);
        $this->sql->where('brand_id', $id);
        
        try{
            if ($this->sql->delete($this->brand))
            {
                $this->brandStatus = true;
            }
        }catch(QueryException $e){

            $this->brandMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}