<?php

namespace App\Http\Controllers\Users\Applications;

use Illuminate\Support\Str;
use App\ErrorHandler\DatabaseErrors;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Users\Applications\User;

class CreateUser extends User
{
    public function create()
    {
        $user = new $this->model;
        $user->dni        =  $this->user['Dni'];
        $user->names      =  Str::upper($this->user['Names']);
        $user->surnames   =  Str::upper($this->user['Surnames']);
        $user->birthday   =  $this->user['Birthday'] ?? NULL;
        $user->address    =  Str::upper($this->user['Address']) ?? NULL;
        $user->phone      =  $this->user['Phone'];
        $user->email      =  Str::lower($this->user['Email']);
        $user->password   =  bcrypt($this->user['Password']);
        $user->status_id  =  1;
        $user->rol_id     =  $this->user['Rol'];

       try {
            if($user->save())
            {
                $this->userStatus = true;
                $this->user = $user;
            }
       }catch(QueryException $error) {
            \Log::info($error);
            $this->userMessage = DatabaseErrors::handle($error);
       }
    }
}
