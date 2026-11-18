<?php

namespace App\Apps\CmsproOrdersign\Models;

use App\Models\BaseModel;

class OrdersignRecord extends BaseModel
{
    protected $table = 'app_cmspro_ordersign_records';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';

    const MEAL_BREAKFAST = 'breakfast';
    const MEAL_LUNCH = 'lunch';
    const MEAL_DINNER = 'dinner';

    const STATUS_CANCELLED = 0;
    const STATUS_CONFIRMED = 1;

    const NOT_LATE = 0;
    const IS_LATE = 1;

    protected $fillable = [
        'user_id',
        'user_name',
        'meal_type',
        'meal_name',
        'sign_date',
        'sign_time',
        'is_late',
        'remark',
        'status',
    ];

    protected $casts = [
        'is_late' => 'integer',
        'status' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(OrdersignUser::class, 'user_id');
    }

    public function scopeToday($query)
    {
        return $query->where('sign_date', date('Y-m-d'));
    }

    public function scopeByMeal($query, string $mealType)
    {
        return $query->where('meal_type', $mealType);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function getMealTypeTextAttribute(): string
    {
        return match ($this->meal_type) {
            self::MEAL_BREAKFAST => '早餐',
            self::MEAL_LUNCH => '午餐',
            self::MEAL_DINNER => '晚餐',
            default => '未知',
        };
    }
}
