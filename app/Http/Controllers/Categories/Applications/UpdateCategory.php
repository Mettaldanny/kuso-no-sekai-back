<?php

namespace App\Http\Controllers\Categories\Applications;
use App\Http\Controllers\Categories\Applications\Category;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateCategory extends Category
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('category_id', $id);

      try {
          if($this->sql->update($this->category)){
              $this->categoryStatus = true;
          }else{
              $this->categoryStatus = false;
          }
      }catch(QueryException $e) {
          
        $this->categoryStatus = false;
        $this->categoryMessage = DatabaseErrors::handle($e);
        Log::warning($this->categoryMessage);
      }
    }
}
