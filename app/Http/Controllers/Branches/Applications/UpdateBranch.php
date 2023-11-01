<?php

namespace App\Http\Controllers\Branch\Applications;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Branch\Applications\Branch;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateBranch extends Branch
{
    public function update($id)
    {
        $this->initConsult(['branch_id']);
        $this->sql->where('branch_id', $id);
        
        try{
            if ($this->sql->update($this->branch)) {
                $this->branchStatus = true;
            }
        }catch(QueryException $e){    
            $this->branchMessage = DatabaseErrors::handle($e);
            Log::info($this->branchMessage);
        }
    }
}