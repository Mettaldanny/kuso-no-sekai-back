<?php

namespace App\Http\Controllers\Categories\Applications;

use App\Http\Controllers\Categories\Applications\Category;


class GetCategory extends Category
{
    public function getAllCategories($paginate, $select = ['*'])
    {
      $this->initConsult($select);
      $this->objectPaginate($paginate);
    }

    public function getCategoryByParam($param, $value, $paginate, $select = ['*'])
    {
      $this->initConsult($select);
      $this->sql->where($param, $value);
      $this->objectPaginate($paginate);
    }

    private function objectPaginate($paginate)
    {
      if($paginate == 1)
      {
        if($this->category = $this->endConsult(1))
        {
          $this->categoryStatus = true;
        }
      }else{
        if($this->categories = $this->endConsult($paginate))
        {
          $this->categoryStatus = true;
        }
      }
    }
}
