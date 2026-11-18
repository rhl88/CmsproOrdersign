<?php

namespace App\Apps\CmsproOrdersign\Controllers\Admin;

use App\Apps\CmsproOrdersign\Models\OrdersignMeal;
use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;

class MealController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('cmspro.ordersign::Admin.meals.index');
    }

    public function apiList()
    {
        $meals = OrdersignMeal::orderBy('sort')->get();
        return ApiResponse::success($meals);
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:app_cmspro_ordersign_meals,code',
            'name' => 'required|string|max:20',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'sort' => 'nullable|integer',
            'status' => 'nullable|integer|in:0,1',
        ]);

        $meal = OrdersignMeal::create(array_merge($validated, [
            'sort' => $validated['sort'] ?? 0,
            'status' => $validated['status'] ?? 1,
        ]));

        return ApiResponse::success($meal, '创建成功');
    }

    public function apiUpdate(Request $request, $id)
    {
        $meal = OrdersignMeal::find($id);
        if (!$meal) {
            return ApiResponse::error(40401, '餐别不存在');
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:20',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'sort' => 'nullable|integer',
            'status' => 'nullable|integer|in:0,1',
        ]);

        $meal->update($validated);
        return ApiResponse::success($meal, '更新成功');
    }

    public function apiDelete($id)
    {
        $meal = OrdersignMeal::find($id);
        if (!$meal) {
            return ApiResponse::error(40401, '餐别不存在');
        }

        $meal->delete();
        return ApiResponse::success(null, '删除成功');
    }

    public function apiToggleStatus($id)
    {
        $meal = OrdersignMeal::find($id);
        if (!$meal) {
            return ApiResponse::error(40401, '餐别不存在');
        }

        $meal->update(['status' => $meal->status === 1 ? 0 : 1]);
        return ApiResponse::success($meal, '状态已更新');
    }
}
