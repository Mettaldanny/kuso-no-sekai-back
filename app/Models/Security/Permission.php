<?php

namespace App\Models\Security;

use App\Models\Security\Role;
use App\Models\Security\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $primaryKey = 'permission_id';

    protected $fillable = [
        'permission_name',
        'permission_slug',
        'permission_status',
        'module_id'
    ];

    public function module()
    {
        return $this->belongsTo(
            Module::class,
            'module_id',
            'module_id'
        );
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'role_permissions',
            'permission_id',
            'role_id'
        );
    }
}
