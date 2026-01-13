<?php

namespace App\Http\Controllers\Categories\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Categories\Applications\DeleteCategory;

class DeleteCategoryController extends Controller
{
    public function delete($id)
    {
        $alert = 'No se ha podido eliminar la categoría, intente nuevamente';
        $code = 400;
        $data = [];
        $messages = [];
        $status = false;

        try{

            $getProduct = new GetProduct();
            $getProduct->getProductByParam('category_id', $id, 2);

            if(count($getProduct->products) > 0)
            {
                $messages [] = "No se puede eliminar la categoría, tiene productos vinculados a la misma.";
            }else{
                $deleteCategory = new DeleteCategory();
                $deleteCategory->delete($id);

                if($deleteCategory->categoryStatus == true)
                {
                    $alert = "Se ha eliminado correctamente la categoría.";
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
            $alert = $e->getMessage();
        }

        return [
            'alert'     =>  $alert,
            'code'      =>  $code,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status,
        ];
    }
}
