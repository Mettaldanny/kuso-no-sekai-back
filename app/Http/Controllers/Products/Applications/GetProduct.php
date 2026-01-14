<?php

namespace App\Http\Controllers\Products\Applications;

use App\Http\Controllers\Products\Applications\Product;

class GetProduct extends Product
{
    private function objectPaginate($paginate)
    {
        if($paginate == 1)
        {
            if($this->product = $this->endConsult(1))
            {
              $this->productStatus = true;
            }
        }else{
            if($this->products = $this->endConsult($paginate))
            {
              $this->productStatus = true;
            }
        }
    }

    public function getAllProducts($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getProductByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getAllProductsWithCategories($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->join('categories', 'categories.category_id', 'products.category_id')
                  ->join('series', 'series.serie_id', 'products.serie_id');
        $this->objectPaginate($paginate);
    }

    public function getProductInformationByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                  ->join('categories', 'categories.category_id', 'products.category_id')
                  ->join('series', 'series.serie_id', 'products.serie_id');
        $this->objectPaginate($paginate);
    }
}
