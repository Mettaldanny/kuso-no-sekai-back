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
        $category->code          = Str::upper($this->category['Code']);
        $category->name          = Str::upper($this->category['Name']);
        $category->description   = Str::upper($this->category['Description']);
        $category->status_id     = 1;

        try {
          if($category->save()){
            $this->categoryStatus = true;
            $this->category = $category;

          }
        }catch(QueryException $e) {
          $this->categoryMessage = DatabaseErrors::handle($e);
          Log::warning($this->categoryMessage);
        }
    }
}
