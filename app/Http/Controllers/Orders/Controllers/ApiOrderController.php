<?php

namespace App\Http\Controllers\Orders\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Orders\Applications\GetOrder;
use App\Http\Controllers\Orders\Controllers\CreateOrderController;
use App\Http\Controllers\Orders\Controllers\DeleteOrderController;
use App\Http\Controllers\Orders\Controllers\UpdateOrderController;

class ApiOrderController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $order = new CreateOrderController();
        return $order->store($request);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $order = new UpdateOrderController();
        return $order->update($request, $id);
    }

    public function destroy(string $id)
    {
        $order = new DeleteOrderController();
        return $order->delete($id);
    }
}
