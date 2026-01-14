<?php

namespace App\Http\Controllers\Providers\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Providers\Applications\Provider;

class UpdateProvider extends Provider
{
    public function update($id)
    {
        $this->initConsult();
        $this->sql->where('provider_id', $id);

        try {
            if($this->sql->update($this->provider))
            {
                $this->providerStatus = true;
            }else{
              $this->providerMessage = "No hay cambios para modificar el proveedor.";
            }
        }catch(QueryException $error){

            $this->providerMessage = DatabaseErrors::handle($error);
            \Log::info($this->providerMessage);
        }
    }
}
