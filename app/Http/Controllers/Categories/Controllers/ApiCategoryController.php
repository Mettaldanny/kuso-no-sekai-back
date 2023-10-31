<?php

namespace App\Http\Controllers\Categories\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Categories\Controllers\CreateCategoryController;
use App\Http\Controllers\Categories\Controllers\UpdateCategoryController;
use App\Http\Controllers\Categories\Applications\GetCategory;

class ApiCategoryController extends Controller
{
    public function index()
    {
      $data = null;
      $status = false;
      $messages = [];
      $alert = 'No se ha podido obtener la información de las categorias, intente nuevamente';

      $getCategory = new GetCategory();
      $category->getCategoryByParam('category_name', $request->get('Name'));
      if($category->category != null)
      {
        $data = $category->category;
        $alert = 'Se ha encontrado la categoria';
        $status = true;
      }

      return [
        'data'    =>  $data,
        'status'  =>  $status,
        'alert'   =>  $alert,
        'messages'=>  $messages
      ];
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
      $category = new CreateCategoryController();
      return $category->store($request);

    }

    public function show($id, Request $request)
    {
        $data = null;
        $status = false;
        $messages = [];
        $alert = 'No se ha podido obtener la información de las categorias, intente nuevamente';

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
        return [
          'data'    =>  $data,
          'status'  =>  $status,
          'alert'   =>  $alert,
          'messages'=>  $messages
        ];
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $category = new UpdateCategoryController();
        return $category->update($request, $id);
    }

    public function destroy($id)
    {
        //
    }
}
