<?php

namespace App\Http\Controllers\Branch\Applications;


use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Branch\Applications\Branch;

class DeleteBranch extends Branch
{
    public function update($id)
    {
        $this->initConsult(['branch_id']);
        $this->sql->where('branch_id', $id);
        
        try{
            if ($this->sql->delete($this->branch))
            {
                $this->branchStatus = true;
            }
        }catch(QueryException $e){

            $this->branchMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}