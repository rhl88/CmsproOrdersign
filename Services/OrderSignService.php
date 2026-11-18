<?php

namespace App\Apps\CmsproOrdersign\Services;

use App\Apps\CmsproOrdersign\Models\OrdersignMeal;
use App\Apps\CmsproOrdersign\Models\OrdersignRecord;
use App\Apps\CmsproOrdersign\Models\OrdersignUser;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderSignService
{
    /**
     * 获取当前餐别信息
     */
    public function getCurrentMeal(): ?array
    {
        $meals = OrdersignMeal::enabled()->orderBy('sort')->get();
        $now = Carbon::now();
        $currentTime = $now->format('H:i');

        foreach ($meals as $meal) {
            if ($currentTime >= $meal->start_time && $currentTime <= $meal->end_time) {
                return $this->formatMealInfo($meal);
            }
        }

        $allowCrossMeal = $this->getConfigValue('allow_cross_meal', false);
        if ($allowCrossMeal) {
            return $this->getNextMeal($meals);
        }

        return null;
    }

    /**
     * 获取所有餐别配置
     */
    public function getAllMeals(): array
    {
        $meals = OrdersignMeal::orderBy('sort')->get();
        return $meals->map(function ($meal) {
            return $this->formatMealInfo($meal);
        })->toArray();
    }

    /**
     * 获取指定餐别
     */
    public function getMealByCode(string $code): ?OrdersignMeal
    {
        return OrdersignMeal::where('code', $code)->first();
    }

    /**
     * 执行签到
     */
    public function signIn(int $userId, string $mealType, string $remark = ''): array
    {
        $user = OrdersignUser::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => '用户不存在'];
        }

        $meal = OrdersignMeal::where('code', $mealType)->enabled()->first();
        if (!$meal) {
            return ['success' => false, 'message' => '无效的餐别类型'];
        }

        $today = Carbon::now()->format('Y-m-d');
        $exists = OrdersignRecord::where('user_id', $userId)
            ->where('meal_type', $mealType)
            ->where('sign_date', $today)
            ->where('status', OrdersignRecord::STATUS_CONFIRMED)
            ->exists();

        if ($exists) {
            return ['success' => false, 'message' => '今日该餐别已签到'];
        }

        $now = Carbon::now();
        $currentTime = $now->format('H:i');
        $isLate = ($currentTime > $meal->end_time) ? 1 : 0;

        DB::beginTransaction();
        try {
            $record = OrdersignRecord::create([
                'user_id' => $userId,
                'user_name' => $user->name,
                'meal_type' => $mealType,
                'meal_name' => $meal->name,
                'sign_date' => $today,
                'sign_time' => $now->format('H:i:s'),
                'is_late' => $isLate,
                'remark' => $remark,
                'status' => OrdersignRecord::STATUS_CONFIRMED,
            ]);

            $user->update(['last_login_at' => $now]);

            DB::commit();

            return [
                'success' => true,
                'data' => $record,
                'message' => $isLate ? '签到成功（已超时）' : '签到成功',
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return ['success' => false, 'message' => '签到失败：' . $e->getMessage()];
        }
    }

    /**
     * 用户登录验证
     */
    public function userLogin(string $name, string $password): array
    {
        $user = OrdersignUser::where('name', $name)->active()->first();

        if (!$user) {
            return ['success' => false, 'message' => '用户不存在或已禁用'];
        }

        $requirePassword = $this->getConfigValue('require_password', true);
        if ($requirePassword && !$user->verifyPassword($password)) {
            return ['success' => false, 'message' => '密码错误'];
        }

        $user->update(['last_login_at' => Carbon::now()]);

        return [
            'success' => true,
            'data' => $user,
        ];
    }

    /**
     * 创建用户
     */
    public function createUser(array $data): array
    {
        $exists = OrdersignUser::where('name', $data['name'])->exists();
        if ($exists) {
            return ['success' => false, 'message' => '姓名已存在'];
        }

        $user = OrdersignUser::create([
            'name' => $data['name'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? '',
            'department' => $data['department'] ?? '',
            'status' => $data['status'] ?? 1,
        ]);

        return ['success' => true, 'data' => $user];
    }

    /**
     * 获取签到记录列表
     */
    public function getRecords(array $params): array
    {
        $query = OrdersignRecord::with('user');

        if (!empty($params['user_name'])) {
            $query->where('user_name', 'like', '%' . $params['user_name'] . '%');
        }

        if (!empty($params['meal_type'])) {
            $query->where('meal_type', $params['meal_type']);
        }

        if (!empty($params['start_date'])) {
            $query->where('sign_date', '>=', $params['start_date']);
        }

        if (!empty($params['end_date'])) {
            $query->where('sign_date', '<=', $params['end_date']);
        }

        if (isset($params['status']) && $params['status'] !== '') {
            $query->where('status', $params['status']);
        }

        $pageSize = $params['page_size'] ?? 20;
        $records = $query->orderBy('sign_date', 'desc')
            ->orderBy('sign_time', 'desc')
            ->paginate($pageSize);

        return [
            'items' => $records->items(),
            'pagination' => [
                'total' => $records->total(),
                'page' => $records->currentPage(),
                'page_size' => $pageSize,
                'total_pages' => $records->lastPage(),
            ],
        ];
    }

    /**
     * 获取用户签到记录
     */
    public function getUserRecords(int $userId, array $params): array
    {
        $query = OrdersignRecord::where('user_id', $userId);

        if (!empty($params['start_date'])) {
            $query->where('sign_date', '>=', $params['start_date']);
        }

        if (!empty($params['end_date'])) {
            $query->where('sign_date', '<=', $params['end_date']);
        }

        $pageSize = $params['page_size'] ?? 20;
        $records = $query->orderBy('sign_date', 'desc')
            ->orderBy('sign_time', 'desc')
            ->paginate($pageSize);

        return [
            'items' => $records->items(),
            'pagination' => [
                'total' => $records->total(),
                'page' => $records->currentPage(),
                'page_size' => $pageSize,
                'total_pages' => $records->lastPage(),
            ],
        ];
    }

    /**
     * 获取统计数据
     */
    public function getStatistics(array $params): array
    {
        $startDate = $params['start_date'] ?? date('Y-m-01');
        $endDate = $params['end_date'] ?? date('Y-m-t');

        $totalRecords = OrdersignRecord::where('sign_date', '>=', $startDate)
            ->where('sign_date', '<=', $endDate)
            ->where('status', OrdersignRecord::STATUS_CONFIRMED)
            ->count();

        $lateCount = OrdersignRecord::where('sign_date', '>=', $startDate)
            ->where('sign_date', '<=', $endDate)
            ->where('is_late', 1)
            ->count();

        $mealStats = [];
        $mealCounts = [];
        $meals = OrdersignMeal::enabled()->get();
        foreach ($meals as $meal) {
            $count = OrdersignRecord::where('sign_date', '>=', $startDate)
                ->where('sign_date', '<=', $endDate)
                ->where('meal_type', $meal->code)
                ->where('status', OrdersignRecord::STATUS_CONFIRMED)
                ->count();
            $mealStats[] = [
                'code' => $meal->code,
                'name' => $meal->name,
                'icon' => $meal->icon,
                'count' => $count,
                'time_range' => $meal->start_time . ' - ' . $meal->end_time,
            ];
            $mealCounts[$meal->code . '_count'] = $count;
        }

        $activeUsers = OrdersignRecord::where('sign_date', '>=', $startDate)
            ->where('sign_date', '<=', $endDate)
            ->distinct('user_id')
            ->count('user_id');

        $result = [
            'total_records' => $totalRecords,
            'late_count' => $lateCount,
            'late_rate' => $totalRecords > 0 ? round($lateCount / $totalRecords * 100, 2) : 0,
            'active_users' => $activeUsers,
            'meal_stats' => $mealStats,
        ];

        $result = array_merge($result, $mealCounts);

        return $result;
    }

    /**
     * 获取今日签到状态
     */
    public function getTodayUserStatus(int $userId): array
    {
        $today = date('Y-m-d');
        $meals = OrdersignMeal::enabled()->orderBy('sort')->get();
        $status = [];

        foreach ($meals as $meal) {
            $record = OrdersignRecord::where('user_id', $userId)
                ->where('meal_type', $meal->code)
                ->where('sign_date', $today)
                ->where('status', OrdersignRecord::STATUS_CONFIRMED)
                ->first();

            $status[] = [
                'meal_code' => $meal->code,
                'meal_name' => $meal->name,
                'is_signed' => $record ? true : false,
                'sign_time' => $record ? $record->sign_time : null,
                'is_late' => $record ? $record->is_late : 0,
                'time_range' => $meal->start_time . ' - ' . $meal->end_time,
            ];
        }

        return $status;
    }

    /**
     * 格式化餐别信息
     */
    protected function formatMealInfo(OrdersignMeal $meal): array
    {
        return [
            'id' => $meal->id,
            'code' => $meal->code,
            'name' => $meal->name,
            'start_time' => $meal->start_time,
            'end_time' => $meal->end_time,
            'icon' => $meal->icon,
            'color' => $meal->color,
            'status' => $meal->status,
            'is_active' => $meal->isInTimeRange(),
        ];
    }

    /**
     * 获取下一个可用餐别
     */
    protected function getNextMeal($meals): ?array
    {
        $now = Carbon::now();
        $currentTime = $now->format('H:i');

        $nextMeal = null;
        $minDiff = PHP_INT_MAX;

        foreach ($meals as $meal) {
            $startTime = Carbon::createFromFormat('H:i', $meal->start_time);
            $diff = $startTime->diffInMinutes($now, false);

            if ($diff > 0 && $diff < $minDiff) {
                $minDiff = $diff;
                $nextMeal = $meal;
            }
        }

        if ($nextMeal) {
            return $this->formatMealInfo($nextMeal);
        }

        return $this->formatMealInfo($meals->first());
    }

    /**
     * 读取配置值
     */
    protected function getConfigValue(string $key, $default = null)
    {
        $fullKey = 'app_cmspro_ordersign_' . $key;
        $value = cache()->remember('config_item_' . $fullKey, 3600, function () use ($fullKey) {
            try {
                $item = \App\Models\ConfigItem::where('code', $fullKey)->first();
                return $item ? $item->value : null;
            } catch (\Throwable $e) {
                return null;
            }
        });

        if ($value === null || $value === '') {
            return $default;
        }

        if ($value === '1' || $value === '0') {
            return (bool) $value;
        }

        return $value;
    }
}
