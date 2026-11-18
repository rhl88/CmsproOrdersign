<?php

namespace App\Apps\CmsproOrdersign\Controllers\User;

use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Apps\CmsproOrdersign\ServiceProvider;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RecordController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $appBase = ServiceProvider::getAppBase();
        return view('cmspro.ordersign::User.records.index', compact('appBase'));
    }

    public function apiList(Request $request)
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return ApiResponse::error(40101, '请先登录');
        }

        $params = $request->only(['start_date', 'end_date', 'page_size']);
        $result = $this->service->getUserRecords($userId, $params);
        return ApiResponse::success($result);
    }
}
