<?php

namespace App\Http\Controllers\Customers\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Customers\Controllers\CreateCustomerController;
use App\Http\Controllers\Customers\Controllers\UpdateCustomerController;

class ApiCustomerController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $customer  = new CreateCustomerController();
        return $customer->store($request);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $customer  = new UpdateCustomerController();
        return $customer->update($id, $request);
    }

    public function destroy(string $id)
    {
        //
    }
}
