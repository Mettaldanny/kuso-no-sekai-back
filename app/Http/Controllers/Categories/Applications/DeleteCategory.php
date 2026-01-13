<?php

namespace App\Http\Controllers\Categories\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Categories\Applications\Category;

class DeleteCategory extends Category
{
    public function delete($id)
    {
        $this->initConsult();
        $this->sql->where('category_id', $id);

        try {
            if($this->sql->delete($this->category))
            {
                $this->categoryStatus = true;
            }else{
                $this->categoryMessage = "Error de base de datos al eliminar la categoría.";
            }
        }catch(QueryException $e){
            $this->categoryMessage = DatabaseErrors::handle($e);
            \Log::warning($e);
        }
    }
}
