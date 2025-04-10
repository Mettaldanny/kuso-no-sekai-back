<?php

namespace App\Http\Controllers\Branch\Applications;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Branch\Applications\Branch;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateBranch extends Branch
{
    public function create()
    {
        $branch = new $this->model;
        $branch->name           =   Str::upper($this->branch['Name']);
        $branch->address        =   Str::upper($this->branch['Address']) ?? NULL;
        $branch->latitude       =   $this->branch['Latitude'];
        $branch->longitude      =   $this->branch['Longitude'];
        $branch->postal_code    =   $this->branch['Postal_Code'];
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
            Log::info($this->branchMessage . ' error en la creación de sucursales.');
        }
    }
}