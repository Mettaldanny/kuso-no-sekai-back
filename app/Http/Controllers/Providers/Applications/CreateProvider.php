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
        $provider->provider_tradename       = Str::upper($this->provider['Tradename']);
        $provider->provider_description     = Str::upper($this->provider['Description']);
        $provider->provider_ruc             = $this->provider['Ruc'];
        $provider->provider_address         = $this->provider['Address'];
        $provider->provider_social_reason   = Str::upper($this->provider['Social_Reason']);
        $provider->provider_email           = Str::lower($this->provider['Email']);
        $provider->provider_phone           = $this->provider['Phone'];
        $provider->status_id                = 1;

        try {
          if($provider->save()){
            $this->providerStatus = true;
            $this->provider = $provider;

          }else{
            $this->providerStatus = false;
          }
        }catch(QueryException $error) {
          
          $this->providerMessage = DatabaseErrors::handle($error);
          Log::info($this->providerMessage);
          $this->providerStatus = false;
        }
    }
}
