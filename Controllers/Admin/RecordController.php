<?php

namespace App\Apps\CmsproOrdersign\Controllers\Admin;

use App\Apps\CmsproOrdersign\Models\OrdersignRecord;
use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;

class RecordController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('cmspro.ordersign::Admin.records.index');
    }

    public function apiList(Request $request)
    {
        $params = $request->only([
            'user_name', 'meal_type', 'start_date', 'end_date',
            'status', 'page_size',
        ]);
        $params['page_size'] = $request->input('limit', $params['page_size'] ?? 20);

        $result = $this->service->getRecords($params);
        return ApiResponse::success($result);
    }

    public function apiDetail($id)
    {
        $record = OrdersignRecord::with('user')->find($id);
        if (!$record) {
            return ApiResponse::error(40401, '记录不存在');
        }
        return ApiResponse::success($record);
    }

    public function apiDelete($id)
    {
        $record = OrdersignRecord::find($id);
        if (!$record) {
            return ApiResponse::error(40401, '记录不存在');
        }

        $record->delete();
        return ApiResponse::success(null, '删除成功');
    }

    public function apiBatchDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return ApiResponse::error(40001, '请选择要删除的记录');
        }

        OrdersignRecord::whereIn('id', $ids)->delete();
        return ApiResponse::success(null, '批量删除成功');
    }

    public function apiCancel($id)
    {
        $record = OrdersignRecord::find($id);
        if (!$record) {
            return ApiResponse::error(40401, '记录不存在');
        }

        $record->update(['status' => OrdersignRecord::STATUS_CANCELLED]);
        return ApiResponse::success(null, '已取消签到');
    }
}
