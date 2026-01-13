<?php

namespace App\Http\Controllers\Categories\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Categories\Applications\GetCategory;
use App\Http\Controllers\Categories\Controllers\CreateCategoryController;
use App\Http\Controllers\Categories\Controllers\DeleteCategoryController;
use App\Http\Controllers\Categories\Controllers\UpdateCategoryController;

class ApiCategoryController extends Controller
{

    public function store(Request $request)
    {
        $category = new CreateCategoryController();
        return $category->store($request);
    }

    public function show($id, Request $request)
    {
        $alert = 'No se ha podido obtener la información de las categorias, intente nuevamente';
        $data = null;
        $messages = [];
        $status = false;

        try{
            
            $getCategory = new GetCategory();
    
            switch($id)
            {
                case 'categoryByName':
                    $getCategory->getCategoryByParam('category_name', $request->get('Name'), 1);
    
                    if($getCategory->category != null)
                    {
                        $data = $getCategory->category;
                        $alert = 'Se ha encontrado la categoria';
                        $status = true;
                    }
    
                break;
    
                case 'allCategories':
                    $getCategory->getAllCategories(2);
    
                    if(count($getCategory->categories) > 0)
                    {
                        $data = $getCategory->categories;
                        $status = true;
                        $alert = 'Se ha encontrado las categorias';
                    }
    
                break;
            }
        }catch(\Exception $e){
            \Log::info($e);
            $messages [] = $e->getMessage();
        }

        return [
          'alert'     =>  $alert,
          'data'      =>  $data,
          'messages'  =>  $messages,
          'status'    =>  $status
        ];
    }

    public function update(Request $request, $id)
    {
        $category = new UpdateCategoryController();
        return $category->update($request, $id);
    }

    public function destroy($id)
    {
        $category = new DeleteCategoryController();
        return $category->delete($id);
    }
}
