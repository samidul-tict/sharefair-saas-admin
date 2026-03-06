<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserRoleMapping extends Model
{
    use HasFactory;

    protected $table = 'user_role_mapping';

    protected $primaryKey = 'id';

    public $timestamps = false; 
    // কারণ created_date / last_modified_date custom field

    protected $fillable = [
        'user_id',
        'role_value',
        'tenant_id',
        'is_active',
        'created_by',
        'created_date',
        'modified_by',
        'last_modified_date',
    ];

    protected $casts = [
        'is_active'           => 'boolean',
        'created_date'        => 'datetime',
        'last_modified_date'  => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */

    // role_value -> data_element.value
    public function role()
    {
        return $this->belongsTo(DataElement::class, 'role_value', 'value');
    }

    // user_role_mapping.user_id -> users.id
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // created_by -> users.id
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    // modified_by -> users.id
    public function modifiedBy()
    {
        return $this->belongsTo(User::class, 'modified_by', 'id');
    }

    // tenant_id -> tenants.id
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }
}
