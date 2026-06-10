<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use App\Models\User;

class Company extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    
    public $incrementing = true;
    public $timestamps = true;
    protected $table = 'companies';
    protected $primaryKey = 'company_id';

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'company_users',
            'company_id',
            'user_id'
        );
    }
}
