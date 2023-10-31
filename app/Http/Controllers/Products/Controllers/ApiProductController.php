<?php

namespace App\Http\Controllers\Products\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Products\Controllers\CreateProductController;
use App\Http\Controllers\Products\Controllers\UpdateProductController;

class ApiProductController extends Controller
{
    public function index()
    {
      $data = null;
      $status = false;
      $messages = [];
      $alert = 'No se ha podido obtener la información de los productos, intente nuevamente';

      $getProduct = new GetProduct();
      $getProduct->getAllProductsWithCategories(3);
      if(count($getProduct->products) > 0)
      {
        $data = $getProduct->products;
        $alert = 'Se ha encontrado los productos';
        $status = true;
      }

      return [
        'data'    =>  $data,
        'status'  =>  $status,
        'alert'   =>  $alert,
        'messages'=>  $messages
      ];
    }

    public function store(Request $request)
    {
        $product = new CreateProductController();
        return $product->store($request);
    }

    public function show($id, Request $request)
    {
      $data = null;
      $status = false;
      $messages = [];
      $alert = 'No se ha podido obtener la información de los productos, intente nuevamente';

      $getProduct = new GetProduct();
      switch($id)
      {
        case 'productByName':
          $getProduct->getProductByParam('product_name', $request->get('Name'), 1);
          if($getProduct->product != null)
          {
            $data = $getProduct->product;
            $alert = 'Se ha encontrado el producto';
            $status = true;
          }
          break;
        case 'allProducts':
          $getProduct->getAllProductsWithCategories(2);
          if(count($getProduct->products) > 0)
          {
            $data = $getProduct->products;
            $status = true;
            $alert = 'Se ha encontrado los productos';
          }
          break;
        case 'productByCode':
          $getProduct->getProductByParam('product_code', $request->get('Code'), 1);
          if($getProduct->product != null)
          {
            $data = $getProduct->product;
            $alert = 'Se ha encontrado el producto';
            $status = true;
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
        $product = new UpdateProductController();
        return $product->update($id, $request);
    }

    public function destroy($id)
    {
        //
    }
}
