<?php

namespace App\Http\Controllers\Sequentials\Applications;

use Illuminate\Database\QueryException;
use App\Http\Controllers\Sequentials\Applications\Sequential;

class CreateSequential extends Sequential
{
    public function create()
    {
        $sequential = new $this->model;
        $sequential->sequential_number  =   $this->sequential['Number'];
        $sequential->branch_id          =   $this->sequential['Branch'];

        try{
            if($sequential->save())
            {
               $this->sequentialStatus = true;
               $this->sequential = $sequential;
            }
        }catch(QueryException $e){
        
            $this->sequentialStatus = false;
            \Log::warning($e);
        }
    }
}