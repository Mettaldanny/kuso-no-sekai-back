<?php

namespace App\Http\Controllers\Employees\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Employees\Applications\CreateEmployee;
use App\Http\Controllers\Employees\Applications\GetEmployee;
use Illuminate\Facades\Validator;

class CreateEmployeesController extends Controller
{
  public function create(Request $request)
  {
    $alert = 'Se ha producido un error al crear el empleado, intente nuevamente';
    $code = 500;
    $data = [];
    $messages = [];
    $status = false;
  
    try{
      $validator = self::validateData($request->all());
  
      if($validator['status'] == false)
      {
        $messages = $validator['messages'];
      }else{

        $getUser = new GetUser();
        $getUser->getUserByParam('email', Str::lower($request->get('Email')), 1);
        $email = $getUser->user;

        $getUser->getUserByParam('dni', $request->get('Dni'), 1);
        $dni = $getUser->user;

        if($email == null && $dni == null)
        {
          $newUser = new CreateUser($request->all());
          $newUser->create();

          if($newUser->userStatus == true)
          {
            $alert = 'Se ha creado correctamente el empleado';
            $code = 200;
            $data = $newUser->user;
            $status = true;
          }else{
            $messages [] = $newUser->userMessage;
          }
        }else{
          $messages [] = ($email != null) ? "El correo electrónico ya se encuentra registrado por otro empleado" : "El dni ya se encuentra utilizado por otro empleado";
        }
      }
    }catch(\Exception $e){
      \Log::info($e);
    }
  
    return [
      'status'    =>  $status,
      'alert'     =>  $alert,
      'messages'  =>  $messages,
      'data'      =>  $data
    ];
  }

  public function validateData($data)
  {
    $status = true;
    $messages = [];
  
    $customMessages = [
      'Dni.required'            =>  'El número de dni del empleado es requerido',
      'Dni.numeric'             =>  'Solo debe ingresar números en el dni',
      'Dni.min'                 =>  'El dni debe tener mínimo 10 caracteres',
      'Dni.max'                 =>  'El dni debe tener máximo 15 caracteres',
      'Names.required'          =>  'El nombre del empleado es requerido',
      'Surnames.required'       =>  'El apellido del empleado es requerido',
      'Email.required'          =>  'El correo electrónico es requerido',
      'Email.email'             =>  'El formato del correo electrónico es incorrecto',
      'Phone.required'          =>  'El número de teléfono es requerido',
      'Phone.numeric'           =>  'El teléfono debe ser escrito solamente con números',
      'Rol.required'            =>  'El rol del empleado es requerido',
      'Password.required'       =>  'La contraseña es requerida',
      'Confirmation_Password.required'  =>  'La confirmación de la contraseña es requerida'
    ];
  
    $rules = [
      'Dni'             =>  'required|numeric|min:10|max:13',
      'Names'           =>  'required',
      'Surnames'        =>  'required',
      'Manager'         =>  'required',
      'Email'           =>  'required|email',
      'Phone'           =>  'required|numeric',
      'Rol'             =>  'required',
      'Password'        =>  'required',
      'Confirmation_Password' =>  'required'
    ];
  
    $validator = Validator::make($data, $rules, $customMessages);
  
    if($validator->fails())
    {
      $messages = $validator->errors()->all();
      $status = false;
    }
  
    return [
      'status'      =>  $status,
      'messages'    =>  $messages
    ];
  }
}
