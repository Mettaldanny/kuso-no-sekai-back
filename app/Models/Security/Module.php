<?php

namespace App\Models\Security;

use App\Models\Security\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    protected $table = 'modules';

    protected $primaryKey = 'module_id';

    protected $fillable = [
        'module_name',
        'module_slug',
        'module_icon',
        'module_order',
        'module_status'
    ];

    public function permissions()
    {
        return $this->hasMany(
            Permission::class,
            'module_id',
            'module_id'
        );
    }
}
