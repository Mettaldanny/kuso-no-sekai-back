<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class PaymentMethod extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    
    public $incrementing = true;
    public $timestamps = true;
    protected $table = 'payments_methods';
    protected $primaryKey = 'payment_method_id';
}
