<?php

namespace App\Http\Controllers\Products\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Products\Applications\CreateProduct;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateProductController extends Controller
{
  public function store(Request $request)
  {
    $status = false;
    $alert = 'Se ha producido un error al crear el producto, intente nuevamente';
    $data = [];
    $messages = [];

    try{
      $validator = $this->validateData($request->all());
  
      if($validator['status'] == false)
      {
        $messages = $validator['messages'];
      }else{
        $code = self::validateCode(Str::upper($request->get('Code')));
        $name = self::validateName(Str::upper($request->get('Name')));

        if($code['status'] == true && $name['status'] == true)
        {
          if($getProduct->product == null)
          {
            $product = new CreateProduct($request->all());
            $product->create();
    
            if($product->productStatus == true)
            {
              $alert = 'Se ha creado correctamente el producto';
              $data = $product->product;
              $status = true;
            }else{
              $messages [] = $product->productMessage;
            }
          }
        }else{          
          $messages [] = ($code['status'] == false) ? $code['messages'] : (($name['status'] == false) ? $name['messages'] : []);
        }  
      }

    }catch(\Exception $e){
      \Log::info($e);
    }

    return [
      'alert'     =>  $alert,
      'data'      =>  $data,
      'messages'  =>  $messages,
      'status'    =>  $status
    ];

  }

  public function validateData($data)
  {
    $status = true;
    $messages = [];

    $customMessages = [
      'Code.required'     =>    'El código del producto es requerido',
      'Name.required'     =>    'El nombre del producto es requerido',
      'Quantity.required' =>    'La cantidad del producto es requerida',
      'Price.required'    =>    'El precio del producto es requerido',
      'Category.required' =>    'La categoría del producto es requerida'
    ];

    $rules = [
      'Code'      =>  'required',
      'Name'      =>  'required',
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

  private static function validateCode ($code)
  {
    $status = true;
    $messages = null;

    $getProduct = new GetProduct();
    $getProduct->getProductByParam('product_code', $code, 1);

    if($getProduct->product != null)
    {
      $status = false;
      $messages = 'El código del producto ya existe';
    }

    return [
      'status'      =>  $status,
      'messages'    =>  $messages
    ];
  }

  private static function validateName($name)
  {
    $status = true;
    $messages = null;

    $getProduct = new GetProduct();
    $getProduct->getProductByParam('product_name', $name, 1);

    if($getProduct->product != null)
    {
      $status = false;
      $messages = 'El nombre del producto ya existe';
    }

    return [
      'status'      =>  $status,
      'messages'    =>  $messages
    ];
  }
}
