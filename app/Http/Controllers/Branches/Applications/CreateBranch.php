<?php

namespace App\Http\Controllers\Branch\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Branch\Applications\Branch;

class CreateBranch extends Branch
{
    public function create()
    {
        $branch = new $this->model;
        $branch->branch_name           =   Str::upper($this->branch['Name']);
        $branch->branch_address        =   Str::upper($this->branch['Address']) ?? NULL;
        $branch->branch_latitude       =   $this->branch['Latitude'];
        $branch->branch_longitude      =   $this->branch['Longitude'];
        $branch->branch_postal_code    =   $this->branch['Postal_Code'];
        $branch->county_id      =   $this->branch['County'];
        $branch->company_id     =   $this->branch['Company'];
        $branch->status_id      =   1;

        try{
            if( $branch->save())
            {            
               $this->branchStatus = true;
               $this->branch = $branch;               
            }
        }catch(QueryException $e){
            $this->branchMessage = DatabaseErrors::handle($e);
            \Log::info($this->branchMessage . ' error en la creación de sucursales.');
        }
    }
}