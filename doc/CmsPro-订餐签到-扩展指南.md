# CmsPro 订餐签到扩展指南

> 版本：1.0.1 | 更新日期：2026-08-20
> 适用应用：CmsproOrdersign v1.0.1+

---

## 一、概述

订餐签到应用提供了完整的签到业务闭环，其他应用可以通过调用其 Service 层方法、查询模型、监听系统钩子等方式进行扩展集成。

## 二、前置检查

在调用订餐签到应用的功能前，请确保：
1. 订餐签到应用已安装且启用
2. 当前用户已登录且有访问权限
3. 目标用户存在于 `app_cmspro_ordersign_users` 表中

## 三、Service 层调用

### 3.1 服务类

```
App\Apps\CmsproOrdersign\Services\OrderSignService
```

### 3.2 获取当前餐别

```php
use App\Apps\CmsproOrdersign\Services\OrderSignService;

$service = app(OrderSignService::class);
$currentMeal = $service->getCurrentMeal();

// 返回值：
// - 有签到时间段时：['code' => 'breakfast', 'name' => '早餐', 'start_time' => '07:00', ...]
// - 无签到时间段时：null
```

### 3.3 执行签到

```php
$result = $service->signIn($userId, 'breakfast', '备注信息');

// 返回值：
// ['success' => true/false, 'data' => 记录对象, 'message' => '签到成功']
```

### 3.4 用户登录验证

```php
$result = $service->userLogin('张三', '123456');

// 返回值：
// ['success' => true/false, 'data' => 用户对象, 'message' => '登录成功']
```

### 3.5 获取签到记录

```php
$params = [
    'user_id' => 1,
    'meal_type' => 'breakfast',  // 可选
    'start_date' => '2026-08-01',
    'end_date' => '2026-08-31',
    'page_size' => 20,
];

$result = $service->getRecords($params);
// 返回带分页的记录列表
```

### 3.6 获取统计数据

```php
$stats = $service->getStatistics([
    'start_date' => '2026-08-01',
    'end_date' => '2026-08-31',
]);

// 返回值：
// [
//     'total_records' => 150,
//     'late_count' => 10,
//     'late_rate' => 6.67,
//     'active_users' => 20,
//     'meal_stats' => [
//         ['code' => 'breakfast', 'name' => '早餐', 'count' => 50],
//         ...
//     ]
// ]
```

### 3.7 获取用户今日签到状态

```php
$status = $service->getTodayUserStatus($userId);
// 返回今日各餐别的签到状态列表
```

## 四、模型引用

### 4.1 OrdersignUser（用户模型）

```php
use App\Apps\CmsproOrdersign\Models\OrdersignUser;

// 查询活跃用户
$users = OrdersignUser::active()->get();

// 根据姓名查找
$user = OrdersignUser::where('name', '张三')->first();
```

**属性列表：**
| 属性 | 类型 | 说明 |
|------|------|------|
| `id` | int | 主键ID |
| `name` | string | 姓名 |
| `password` | string | 加密密码 |
| `phone` | string | 手机号 |
| `department` | string | 部门/科室 |
| `status` | int | 状态：0-禁用 1-启用 |
| `last_login_at` | datetime | 最后登录时间 |
| `create_time` | datetime | 创建时间 |
| `update_time` | datetime | 更新时间 |

### 4.2 OrdersignRecord（签到记录模型）

```php
use App\Apps\CmsproOrdersign\Models\OrdersignRecord;

// 今日签到记录
$records = OrdersignRecord::today()->get();

// 按餐别查询
$breakfastRecords = OrdersignRecord::byMeal('breakfast')->get();

// 已确认的记录
$confirmedRecords = OrdersignRecord::confirmed()->get();
```

**属性列表：**
| 属性 | 类型 | 说明 |
|------|------|------|
| `id` | int | 主键ID |
| `user_id` | int | 用户ID |
| `user_name` | string | 用户姓名（冗余） |
| `meal_type` | string | 餐别：breakfast/lunch/dinner |
| `meal_name` | string | 餐别名称（冗余） |
| `sign_date` | date | 签到日期 |
| `sign_time` | time | 签到时间 |
| `is_late` | int | 是否超时：0-正常 1-超时 |
| `remark` | string | 备注 |
| `status` | int | 状态：0-已取消 1-已确认 |

### 4.3 OrdersignMeal（餐别配置模型）

```php
use App\Apps\CmsproOrdersign\Models\OrdersignMeal;

// 获取启用的餐别
$meals = OrdersignMeal::enabled()->orderBy('sort')->get();

// 检查是否在签到时间段内
$meal = OrdersignMeal::where('code', 'breakfast')->first();
$isActive = $meal->isInTimeRange();
```

**属性列表：**
| 属性 | 类型 | 说明 |
|------|------|------|
| `id` | int | 主键ID |
| `code` | string | 餐别编码（唯一） |
| `name` | string | 餐别名称 |
| `start_time` | string | 签到开始时间 HH:mm |
| `end_time` | string | 签到结束时间 HH:mm |
| `icon` | string | 图标类名 |
| `color` | string | 主题颜色 |
| `sort` | int | 排序 |
| `status` | int | 状态：0-禁用 1-启用 |

## 五、API 接口

### 5.1 用户端接口

| 方法 | URL | 说明 |
|------|-----|------|
| POST | `/user/cmspro/ordersign/checkin/api/register` | 用户注册 |
| POST | `/user/cmspro/ordersign/checkin/api/login` | 用户登录 |
| POST | `/user/cmspro/ordersign/checkin/api/logout` | 用户退出 |
| GET | `/user/cmspro/ordersign/checkin/api/current-user` | 获取当前用户 |
| POST | `/user/cmspro/ordersign/checkin/api/sign` | 执行签到 |
| GET | `/user/cmspro/ordersign/checkin/api/current-meal` | 获取当前餐别 |
| GET | `/user/cmspro/ordersign/checkin/api/today-status` | 获取今日签到状态 |
| GET | `/user/cmspro/ordersign/my-records/api/list` | 获取我的签到记录 |

### 5.2 后台接口

| 方法 | URL | 说明 |
|------|-----|------|
| GET | `/admin/cmspro/ordersign/records/api/list` | 获取签到记录列表 |
| GET | `/admin/cmspro/ordersign/records/api/{id}` | 获取记录详情 |
| POST | `/admin/cmspro/ordersign/records/api/{id}/delete` | 删除记录 |
| POST | `/admin/cmspro/ordersign/records/api/batch-delete` | 批量删除记录 |
| POST | `/admin/cmspro/ordersign/records/api/{id}/cancel` | 取消签到 |
| GET | `/admin/cmspro/ordersign/meals/api/list` | 获取餐别列表 |
| POST | `/admin/cmspro/ordersign/meals/api/store` | 新增餐别 |
| PUT | `/admin/cmspro/ordersign/meals/api/{id}/update` | 更新餐别 |
| DELETE | `/admin/cmspro/ordersign/meals/api/{id}/delete` | 删除餐别 |
| POST | `/admin/cmspro/ordersign/meals/api/{id}/toggle` | 切换餐别状态 |
| GET | `/admin/cmspro/ordersign/statistics/api/overview` | 获取统计概览 |
| GET | `/admin/cmspro/ordersign/statistics/api/trend` | 获取趋势数据 |

## 六、注意事项

1. **数据隔离**：所有表以 `app_cmspro_ordersign_` 为前缀，独立于其他应用
2. **会话管理**：用户端使用 Session 保持登录，默认 999 天
3. **密码加密**：用户密码使用 Laravel Hash::make() 加密存储，禁止明文
4. **并发控制**：签到操作有重复签到检查，同一用户同一餐别当天只允许签到一次
5. **日期格式**：所有日期字段使用 `Y-m-d H:i:s` 格式，禁止 ISO 8601
6. **缓存机制**：配置项读取使用 Laravel Cache，TTL 3600 秒

## 七、版本与更新日志
| 版本 | 日期 | 说明 |
|------|------|------|
| 1.0.1 | 2026-08-20 | 子域名与路径前缀双模式兼容：直接访问子域名根路径或路径前缀根路径即进入应用（根路径由 `CheckInController::home()` 按登录态跳转） |
| 1.0.0 | 2026-08-20 | 初始版本：核心签到功能 + 后台管理 + 响应式用户端 |
