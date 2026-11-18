<?php

namespace App\Apps\CmsproOrdersign\Controllers\Admin;

use App\Apps\CmsproOrdersign\Services\OrderSignService;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;

class StatisticsController
{
    private OrderSignService $service;

    public function __construct(OrderSignService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('cmspro.ordersign::Admin.statistics.index');
    }

    public function apiOverview(Request $request)
    {
        $params = $request->only(['start_date', 'end_date']);
        $stats = $this->service->getStatistics($params);
        return ApiResponse::success($stats);
    }

    public function apiDailyTrend(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-d', strtotime('-30 days')));
        $endDate = $request->input('end_date', date('Y-m-d'));

        $trend = [];
        $current = strtotime($startDate);
        $end = strtotime($endDate);

        while ($current <= $end) {
            $date = date('Y-m-d', $current);
            $dayStats = $this->service->getStatistics([
                'start_date' => $date,
                'end_date' => $date,
            ]);
            $trend[] = array_merge(['date' => $date], $dayStats);
            $current = strtotime('+1 day', $current);
        }

        return ApiResponse::success($trend);
    }
}
