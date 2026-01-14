<?php

namespace App\Http\Controllers\Users\Applications;

use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Users\Applications\User;

class UpdateUser extends User
{
    public function update($id)
    {
      $this->initConsult();
      $this->sql->where('user_id', $id);

      try {
            if($this->sql->update($this->user)){
                $this->userStatus = true;
            }else{
                $this->userMessage = "No existen cambios para actualizar el usuario.";
            }
        }catch(QueryException $error){
            \Log::info($error);
            $this->userMessage = DatabaseErrors::handle($error);
        }
    }
}
