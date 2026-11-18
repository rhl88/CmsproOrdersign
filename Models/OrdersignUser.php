<?php

namespace App\Apps\CmsproOrdersign\Models;

use App\Models\BaseModel;
use Illuminate\Support\Facades\Hash;

class OrdersignUser extends BaseModel
{
    protected $table = 'app_cmspro_ordersign_users';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';

    protected $fillable = [
        'name',
        'password',
        'phone',
        'department',
        'status',
        'last_login_at',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function records()
    {
        return $this->hasMany(OrdersignRecord::class, 'user_id');
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function verifyPassword(string $password): bool
    {
        return Hash::check($password, $this->password);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
