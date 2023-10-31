<?php

namespace App\Http\Controllers\Categories\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Categories\Applications\UpdateCategory;

class UpdateCategoryController extends Controller
{
    public function update(Request $request, $id)
    {
      $status = false;
      $alert = 'Se ha producido un error al actualizar la categoría, intente nuevamente';
      $data = [];
      $messages = null;

      try{
        $validator = $this->validateData($request->all());
  
        if($validator['status'] == false)
        {
          $messages = $validator['messages'];
        }else{
          $dataUpdate = [
            'category_name'         =>  $request->get('Name'),
            'category_code'         =>  $request->get('Code'),
            'category_description'  =>  $request->get('Description'),
            'category_status'       =>  $request->get('Status')
          ];
  
          $category = new UpdateCategory($dataUpdate);
          $category->update($id);
  
          if($category->categoryStatus == true)
          {
            $alert = 'Se ha actualizado la categoría correctamente';
            $status = true;
            $data = $category->category;
          }else{
            $messages [] = $category->$categoryMessage;
          }
        }
      }catch(\Exception $e){
        Log::info($e);
      }

      return [
        'alert'     =>  $alert,
        'status'    =>  $status,
        'data'      =>  $data,
        'meesages'  =>  $messages
      ];
    }

    public function validateData($data)
    {
      $status = true;
      $messages = [];

      $customMessages = [
        'Code.required'     =>    'El código de la categoría es requerido',
        'Name.required'     =>    'El nombre de la categoría es requerido',
        'Status.required'   =>    'El estado de la categoría es requerido'
      ];

      $rules = [
        'Code'       =>  'required',
        'Name'       =>  'required',
        'Status'     =>  'required'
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
