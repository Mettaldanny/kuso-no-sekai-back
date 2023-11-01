<?php

namespace App\Http\Controllers\States\Applications;
use App\Http\Controllers\States\Applications\States;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class CreateStatus extends Status
{
    public function create()
    {
        $status = $this->model;
        $status->name        =   Str::upper($this->status['Name']);

        try{
            if($status->save())
            {
                $this->statusStatus = true;
                $this->status = $status;                
            }
        }catch(QueryException $e){
            $this->statusMessage = DatabaseErrors::handle($e);
            Log::warning($this->statusMessage);
        }
    }
}