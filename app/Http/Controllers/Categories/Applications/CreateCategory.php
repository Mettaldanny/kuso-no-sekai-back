<?php

namespace App\Http\Controllers\Categories\Applications;

use Illuminate\Support\Str;
use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Categories\Applications\Category;

class CreateCategory extends Category
{
    public function create()
    {
        $category = new $this->model;
        $category->category_code            = Str::upper($this->category['Code']);
        $category->category_name            = Str::upper($this->category['Name']);
        $category->category_description     = Str::upper($this->category['Description']);
        $category->status_id                = 1;

        try {
            if($category->save())
            {
                $this->category = $category;
                $this->categoryStatus = true;
            }
        }catch(QueryException $e){
            $this->categoryMessage = DatabaseErrors::handle($e);
            \Log::warning($this->categoryMessage);
        }
    }
}
