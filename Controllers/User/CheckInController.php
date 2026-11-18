<?php

namespace App\Apps\CmsproOrdersign\Controllers\User;

use App\Apps\CmsproOrdersign\Models\OrdersignUser;
use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Apps\CmsproOrdersign\ServiceProvider;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckInController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    /**
     * 首页入口
     *
     * 供子域名模式（访问根路径 /）或路径前缀模式（访问 access_path 根路径）直接进入应用。
     * 已登录时进入签到主页，未登录时进入登录页。未登录的页面跳转由 FrontAuthMiddleware 兜底处理。
     */
    public function home()
    {
        $appBase = ServiceProvider::getAppBase();
        $userId = Session::get('ordersign_user_id');

        return redirect($appBase . ($userId ? '/checkin' : '/checkin/login'));
    }

    public function index()
    {
        $userId = Session::get('ordersign_user_id');
        $user = $userId ? OrdersignUser::find($userId) : null;
        $currentMeal = $this->service->getCurrentMeal();
        $todayStatus = $user ? $this->service->getTodayUserStatus($user->id) : [];
        $meals = $this->service->getAllMeals();
        $appBase = ServiceProvider::getAppBase();

        return view('cmspro.ordersign::User.checkin.index', compact('user', 'currentMeal', 'todayStatus', 'meals', 'appBase'));
    }

    public function showLogin()
    {
        $appBase = ServiceProvider::getAppBase();
        return view('cmspro.ordersign::User.checkin.login', compact('appBase'));
    }

    public function apiLogin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'password' => 'required|string|max:100',
        ]);

        $result = $this->service->userLogin($request->input('name'), $request->input('password'));

        if (!$result['success']) {
            return ApiResponse::error(40001, $result['message']);
        }

        $user = $result['data'];
        Session::put('ordersign_user_id', $user->id);
        Session::put('ordersign_user_name', $user->name);

        return ApiResponse::success([
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'department' => $user->department,
        ], '登录成功');
    }

    public function apiLogout()
    {
        Session::forget('ordersign_user_id');
        Session::forget('ordersign_user_name');
        return ApiResponse::success(null, '退出成功');
    }

    public function apiCurrentUser()
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return ApiResponse::error(40101, '未登录');
        }

        $user = OrdersignUser::find($userId);
        if (!$user) {
            return ApiResponse::error(40401, '用户不存在');
        }

        return ApiResponse::success([
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'department' => $user->department,
        ]);
    }

    public function apiQuickSign(Request $request)
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return ApiResponse::error(40101, '请先登录');
        }

        $mealType = $request->input('meal_type');
        if (!$mealType) {
            $currentMeal = $this->service->getCurrentMeal();
            if (!$currentMeal) {
                return ApiResponse::error(40001, '当前不在签到时间段');
            }
            $mealType = $currentMeal['code'];
        }

        $remark = $request->input('remark', '');
        if (is_null($remark)) {
            $remark = '';
        }
        $result = $this->service->signIn($userId, $mealType, $remark);

        if (!$result['success']) {
            return ApiResponse::error(40001, $result['message']);
        }

        return ApiResponse::success($result['data'], $result['message']);
    }

    public function apiCurrentMeal()
    {
        $currentMeal = $this->service->getCurrentMeal();
        $meals = $this->service->getAllMeals();
        return ApiResponse::success([
            'current_meal' => $currentMeal,
            'meals' => $meals,
        ]);
    }

    public function apiTodayStatus()
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return ApiResponse::error(40101, '请先登录');
        }

        $status = $this->service->getTodayUserStatus($userId);
        return ApiResponse::success($status);
    }

    public function apiRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'password' => 'required|string|min:6|max:100',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
        ]);

        $result = $this->service->createUser($request->only(['name', 'password', 'phone', 'department']));

        if (!$result['success']) {
            return ApiResponse::error(40001, $result['message']);
        }

        return ApiResponse::success(null, '注册成功，请登录');
    }
}
