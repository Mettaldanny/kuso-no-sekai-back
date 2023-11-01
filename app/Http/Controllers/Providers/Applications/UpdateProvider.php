<?php

namespace App\Http\Controllers\Providers\Applications;

use App\Http\Controllers\Providers\Applications\Provider;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;

class UpdateProvider extends Provider
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('provider_id', $id);

      try {
          if($this->sql->update($this->provider)){
              $this->providerStatus = true;
          }else{
              $this->providerStatus = false;
          }
      }catch(QueryException $error){

        $this->providerMessage = DatabaseErrors::handle($error);
        Log::info($this->providerMessage);
        $this->providerStatus = false;
      }
    }
}
