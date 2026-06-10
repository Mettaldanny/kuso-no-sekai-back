<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Company;
use App\Models\User;

class CompanyUser extends Model
{
    use HasFactory;

    protected $table = 'company_users';

    protected $primaryKey = 'company_user_id';

    protected $fillable = [
        'company_id',
        'user_id',
        'company_user_status'
    ];

    public function company()
    {
        return $this->belongsTo(
            Company::class,
            'company_id',
            'company_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }
}
