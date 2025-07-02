<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Controllers\Products\Applications\GetProduct;
use App\Http\Controllers\Products\Applications\UpdateProduct;
use App\Http\Controllers\InventoryMovements\Applications\CreateInventoryMovement;

class UpdateStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;
    public $order;
    public $user;

    public function __construct($data, $order, $user)
    {
        $this->data = $data;
        $this->order = $order;
        $this->user = $user;
    }

    public function handle(): void
    {
        try{
            $getProduct = new GetProduct();
    
            foreach($data as $detail)
            {
                $getProduct->getProductByParam('product_id', $detail['Product'], 1);
                $newQuantity = $getProduct->product->product_quantity - $detail['Quantity'];

                $createInventoryMovement = new CreateInventoryMovement([
                    'Product'       =>  $detail['Product'],
                    'Quantity'      =>  $detail['Quantity'],
                    'Price'         =>  $detail['Price'],
                    'Type'          =>  'Egreso',
                    'User'          =>  $this->user,
                    'Reference'     =>  $this->order,
                    'Reason'        =>  'Órden registrada',
                    'Stock'         =>  $newQuantity
                ]);
    
                $createInventoryMovement->create();
    
                if($createInventoryMovement->inventoryMovementStatus == true)
                {
                    $updateProduct = new UpdateProduct([
                        'product_quantity'  =>  $newQuantity
                    ]);
        
                    $updateProduct->update($detail['Product']);
                }
            }
        }catch(\Exception $e){
            \Log::info($e);
        }
    }
}
