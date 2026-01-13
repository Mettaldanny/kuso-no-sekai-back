<?php

namespace App\Http\Controllers\Brands;

use App\Http\Controllers\Brands\Applications\Brand;

class GetBrand extends Brand
{
    private function objectPaginate ($paginate)
    {
        if($paginate == 1)
        {
            $this->brand = $this->endConsult(1);
        }else{
            $this->brands = $this->endConsult($paginate);
        }
    }

    public function getAllBrands($paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->objectPaginate($paginate);
    }

    public function getBrandByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value);
        $this->objectPaginate($paginate);
    }

    public function getBrandOfProductByParam($param, $value, $paginate, $select = ['*'])
    {
        $this->initConsult($select);
        $this->sql->where($param, $value)
                    ->join('products as p', 'p.brand_id', 'brands.brand_id');
        $this->objectPaginate($paginate);
    }
}