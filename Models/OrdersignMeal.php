<?php

namespace App\Apps\CmsproOrdersign\Models;

use App\Models\BaseModel;

class OrdersignMeal extends BaseModel
{
    protected $table = 'app_cmspro_ordersign_meals';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';

    const CODE_BREAKFAST = 'breakfast';
    const CODE_LUNCH = 'lunch';
    const CODE_DINNER = 'dinner';

    protected $fillable = [
        'code',
        'name',
        'start_time',
        'end_time',
        'icon',
        'color',
        'sort',
        'status',
    ];

    protected $casts = [
        'sort' => 'integer',
        'status' => 'integer',
    ];

    public function scopeEnabled($query)
    {
        return $query->where('status', 1);
    }

    public function getTimeRange(): string
    {
        return $this->start_time . ' - ' . $this->end_time;
    }

    public function isInTimeRange(): bool
    {
        $now = date('H:i');
        return $now >= $this->start_time && $now <= $this->end_time;
    }

    public function getStatusText(): string
    {
        return $this->status === 1 ? '启用' : '禁用';
    }
}
