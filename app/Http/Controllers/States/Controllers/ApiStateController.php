<?php

namespace App\Http\Controllers\States\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\States\Applications\GetStatus;
use App\Http\Controllers\States\Controllers\CreateStatusController;

class ApiStatusController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $createStatus = new CreateStatusController();
        return $createStatus->store($request);
    }

    public function show($id, Request $request)
    {
      $data = null;
      $status = false;
      $messages = [];
      $alert = 'No se ha podido obtener la información de las provincias, intente nuevamente';

      $getState = new GetStatus();
      switch($id)
      {
        case 'stateByName':
          $getState->getStatusByParam('state_name', $request->get('Name'), 1);
          if($getState->status != null)
          {
            $data = $getState->status;
            $alert = 'Se ha encontrado la categoria';
            $status = true;
          }
          break;
        case 'allStates':
          $getState->getAllStates(2);
          if(count($getState->states) > 0)
          {
            $data = $getState->states;
            $status = true;
            $alert = 'Se ha encontrado las provincias';
          }
          break;
      }
      return [
        'data'    =>  $data,
        'status'  =>  $status,
        'alert'   =>  $alert,
        'messages'=>  $messages
      ];
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
