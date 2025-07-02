<?php

namespace App\Http\Controllers\Orders\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Carbon\Carbon;
use App\Jobs\UpdateStock;
use App\Http\Controllers\Orders\Applications\CreateOrder;
use App\Http\Controllers\Sequentials\Applications\GetSequential;
use App\Http\Controllers\Sequentials\Applications\CreateSequential;
use App\Http\Controllers\OrderDetails\Applications\CreateOrderDetail;

class CreateOrderController extends Controller
{
    public function store(Request $request)
    {
        $alert = 'No se pudo crear la orden, intente nuevamente';
        $data = [];
        $messages = [];
        $status = false;

        try{

            $validator = self::validateData($request->all());

            if($validator['status'] == false)
            {
                $messages = $validator['messages'];
            }else{

                $getSequential = new GetSequential();
                $getSequential->getSequentialByParamOrdered('branch_id', $request->get('branch'), 1);

                $sequential = 1;

                if($getSequential->sequential != null)
                {
                    $sequential = $getSequential->sequential->sequential_number + $sequential;
                }

                //Número de Órden
                // id sucursal (3 dígitos) número secuencial (5 dígitos)
                $newSequential = str_pad($request->get('branch'), 3, '0', STR_PAD_LEFT) .  str_pad($sequential, 5, '0', STR_PAD_LEFT);

                $dataCreate = [
                    'Number'            =>  $newSequential,
                    'Issue_Date'        =>  Carbon::now(),
                    'Tip'               =>  $request->get('Tip'),
                    'Customer'          =>  $request->get('Customer'),
                    'Branch'            =>  $request->get('Branch'),
                    'Payment'           =>  $request->get('Payment'),
                    'User'              =>  $request->get('User'),
                    'Gross_Total'       =>  $request->get('GrossTotal'),
                    'Order_Disccount'   =>  $request->get('Disccount'),
                    'Net_Total'         =>  $request->get('Total')
                ];

                $createOrder = new CreateOrder($dataCreate);
                $createOrder->create();

                if($createOrder->orderStatus == true)
                {
                    $details = [];

                    foreach($request->get('Details') as $row => $detail)
                    {
                        $row +=1;

                        $detailCreate = [
                            'Product'   =>  $detail['Product'],
                            'Quantity'  =>  $detail['Quantity'],
                            'Price'     =>  $detail['Price'],
                            'Disccount' =>  $detail['Disccount'],
                            'Subtotal'  =>  $detail['Subtotal']
                        ];

                        $createOrderDetail = new CreateOrderDetail($detailCreate);
                        $createOrderDetail->create();

                        if($createOrderDetail->orderDetailStatus == true)
                        {
                            $details [] = $detailCreate;
                        }else{
                            $messages [] = "Error al crear el ítem $row";
                        }
                    }

                    if(count($request->get('Details')) == count($details))
                    {
                        $alert = 'La órden se ha creado exitosamente.';
                        $code = 200;
                        $data = $createOrder->order;
                        $status = true;
    
                        $createSequential = new CreateSequential([
                            'Number'    =>  $sequential,
                            'Branch'    =>  $request->get('Branch')
                        ]);
    
                        $createSequential->create();

                        UpdateStock::dispatchAfterResponse($details, $createOrder->order->order_id, $request->get('User'));
                    }
                }else{
                    $messages [] = $createOrder->orderMessage;
                }

            }
        }catch(\Exception $e){
            \Log::info($e);
        }

        return [
            'alert'     =>  $alert,
            'data'      =>  $data,
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }

    private function validateData($data)
    {
        $messages = [];
        $status = true;

        $customMessages = [
            'Customer.required'     =>  'Se requiere el cliente',
            'User.required'         =>  'El vendedor es requerido',
            'Branch.required'       =>  'La sucursal es requerida',
            'Payment.required'      =>  'El método de pago es requerido',
            'Details.required'      =>  'Se requiere al menos un producto',
        ];

        $rules = [
            'Customer'  =>  'required',
            'User'      =>  'required',
            'Branch'    =>  'required',
            'Payment'   =>  'required',
            'Details'   =>  'required'
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if($validator->fails())
        {
            $messages = $validator->errors()->all();
            $status = false;
        }

        return [
            'messages'  =>  $messages,
            'status'    =>  $status
        ];
    }
}
