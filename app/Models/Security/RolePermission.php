<?php

namespace App\Models\Security;

use App\Models\Security\Role;
use App\Models\Security\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'role_permissions';

    protected $primaryKey = 'role_permission_id';

    public $timestamps = false;

    protected $fillable = [
        'role_id',
        'permission_id',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function role()
    {
        return $this->belongsTo(
            Role::class,
            'role_id',
            'role_id'
        );
    }

    public function permission()
    {
        return $this->belongsTo(
            Permission::class,
            'permission_id',
            'permission_id'
        );
    }
}
