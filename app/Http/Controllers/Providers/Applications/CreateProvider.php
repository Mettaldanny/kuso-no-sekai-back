<?php

namespace App\Http\Controllers\Providers\Applications;
use App\Http\Controllers\Providers\Applications\Provider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use App\ErrorHandler\DatabaseErrors;


class CreateProvider extends Provider
{
    public function create()
    {
        $provider = new $this->model;
        $provider->tradename       = Str::upper($this->provider['Tradename']);
        $provider->description     = Str::upper($this->provider['Description']);
        $provider->ruc             = $this->provider['Ruc'];
        $provider->address         = $this->provider['Address'];
        $provider->social_reason   = Str::upper($this->provider['Social_Reason']);
        $provider->email           = Str::lower($this->provider['Email']);
        $provider->phone           = $this->provider['Phone'];
        $provider->status_id       = 1;

        try {
          if($provider->save())
          {
            $this->providerStatus = true;
            $this->provider = $provider;

          }
        }catch(QueryException $error) {
          
          $this->providerMessage = DatabaseErrors::handle($error);
          Log::info($this->providerMessage);
        }
    }
}
