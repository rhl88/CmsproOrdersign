<?php

namespace App\Apps\CmsproOrdersign\Controllers\User;

use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Apps\CmsproOrdersign\ServiceProvider;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\Session;

class StatisticsController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return redirect(ServiceProvider::getAppBase() . '/checkin/login');
        }

        $appBase = ServiceProvider::getAppBase();
        return view('cmspro.ordersign::User.statistics.index', compact('appBase'));
    }

    public function apiToday()
    {
        $userId = Session::get('ordersign_user_id');
        if (!$userId) {
            return ApiResponse::error(40101, '请先登录');
        }

        $today = date('Y-m-d');
        $stats = $this->service->getStatistics([
            'start_date' => $today,
            'end_date' => $today,
        ]);

        return ApiResponse::success($stats);
    }
}
