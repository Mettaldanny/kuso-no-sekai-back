<?php

namespace App\Http\Controllers\Categories\Applications;
use App\Http\Controllers\Categories\Applications\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateCategory extends Category
{
    public function create()
    {
        $category = new $this->model;
        $category->category_code          = Str::upper($this->category['Code']);
        $category->category_name          = Str::upper($this->category['Name']);
        $category->category_description   = Str::upper($this->category['Description']);
        $category->category_status        = 1;

        try {
          if($category->save()){
            $this->categoryStatus = true;
            $this->category = $category;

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
