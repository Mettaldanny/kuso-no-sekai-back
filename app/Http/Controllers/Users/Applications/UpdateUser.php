<?php

namespace App\Http\Controllers\Users\Applications;
use App\Http\Controllers\Users\Applications\User;
use Illuminate\Support\Facades\Log;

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
              $this->userStatus = false;
          }
      }catch(Exception $error){
          Log::info($error);
          $this->userStatus = false;
      }
    }
}
