<?php

namespace App\Http\Controllers\Branch\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Branch\Applications\Branch;

class UpdateBranch extends Branch
{
    public function update($id)
    {
        $this->initConsult(['branch_id']);
        $this->sql->where('branch_id', $id);
        
        try{
            if ($this->sql->update($this->branch))
            {
                $this->branchStatus = true;
            }else{
                $this->branchMessage = "No existe cambios que realizar en la sucursal.";
            }
        }catch(QueryException $e){

            $this->branchMessage = DatabaseErrors::handle($e);
            \Log::info($e);
        }
    }
}