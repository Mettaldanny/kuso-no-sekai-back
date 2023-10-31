<?php

namespace App\Http\Controllers\Products\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Products\Applications\UpdateProduct;

class UpdateProductController extends Controller
{
  public function update($id, Request $request)
  {
    $status = false;
    $alert = 'Se ha producido un error al actualizar el producto, intente nuevamente';
    $data = [];
    $messages = null;

    try{
      $validator = self::validateData($request->all());
  
      if($validator['status'] == false)
      {
        $messages = $validator['messages'];
      }else{
  
        $getProduct = new GetProduct();
        $getProduct->getProductByParam('product_id', $id, 1);
  
        if($getProduct->product == null)
        {
          $alert = 'No existe el producto';
        }else {
          if($getProduct->product['product_code'] == $request->get('Code'))
          {
            $dataUpdate = [
              'product_name'        =>  $request->get('Name'),
              'product_quantity'    =>  $request->get('Quantity'),
              'product_price'       =>  $request->get('Price'),
              'product_weight'      =>  $request->get('Weight')?? NULL,
              'product_height'      =>  $request->get('Height')?? NULL,
              'product_photo'       =>  $request->get('Photo')?? NULL,
              'category_id'         =>  $request->get('Category'),
              'serie_id'            =>  $request->get('Serie'),
              'product_status'      =>  $request->get('Status')
            ];
  
            $product = new UpdateCategory($dataUpdate);
            $product->update($id);
  
            if($product->productStatus == true)
            {
              $alert = 'Se ha actualizado el producto correctamente';
              $status = true;
              $data = $product->product;
            }else{
              $messages [] = $product->productMessage;
            }
          }else{
            $messages = ['El código de producto no es correcto'];
          }
        }
      }
    }catch(\Exception $e){
      \Log::info($e);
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
      'Code.required'     =>    'El código del producto es requerido',
      'Name.required'     =>    'El nombre del producto es requerido',
      'Status.required'   =>    'El estado del producto es requerido',
      'Quantity.required' =>    'La cantidad del producto es requerida',
      'Price.required'    =>    'El precio del producto es requerido',
      'Category.required' =>    'La categoría del producto es requerida'
    ];

    $rules = [
      'Code'      =>  'required',
      'Name'      =>  'required',
      'Status'    =>  'required',
      'Quantity'  =>  'required',
      'Price'     =>  'required',
      'Category'  =>  'required'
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
