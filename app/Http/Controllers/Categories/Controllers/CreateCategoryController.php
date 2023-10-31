<?php

namespace App\Http\Controllers\Categories\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Categories\Applications\CreateCategory;
use App\Http\Controllers\Categories\Applications\GetCategory;

class CreateCategoryController extends Controller
{
    public function store(Request $request)
    {
      $status = false;
      $alert = 'Se ha producido un error al crear la categoría, intente nuevamente';
      $data = null;
      $messages = null;

      try{
        $validator = $this->validateData($request->all());
  
        if($validator['status'] == false)
        {
          $messages = $validator['messages'];
        }else{
          $getCategory = new GetCategory();
          $getCategory->getCategoryByParam('category_name', $request->get('Name'), 1);
  
          if($getCategory->category == null)
          {
            $category = new CreateCategory($request->all());
            $category->create();
  
            if($category->categoryStatus == true)
            {
              $status = true;
              $alert = 'Se ha creado correctamente la categoría';
              $data = $category->category;
            }else{
              $messages [] = $categoryMessage;
            }
          }else{
            $messages [] = 'El nombre de la categoría ya existe';
          }
        }
      }catch(\Exception $e){
        \Log::info($e);
      }

      return [
        'status'    =>  $status,
        'alert'     =>  $alert,
        'messages'  =>  $messages,
        'data'      =>  $data
      ];

    }

    public function validateData($data)
    {
      $status = true;
      $messages = [];
      
      $customMessages = [
        'Code.required'     =>    'El código de la categoría es requerido',
        'Name.required'     =>    'El nombre de la categoría es requerido'
      ];

      $rules = [
        'Code'       =>  'required',
        'Name'       =>  'required'
      ];

      $validator = Validator::make($data, $rules, $customMessages);

      if($validator->fails())
      {
        $messages = $validator->errors()->all();
        $status = false;
      }

      return [
        'status'      =>  $status,
        'messages'    =>  $messages
      ];
    }
}
