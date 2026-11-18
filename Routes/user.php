<?php

use Illuminate\Support\Facades\Route;
use App\Apps\CmsproOrdersign\Controllers\User\CheckInController;
use App\Apps\CmsproOrdersign\Controllers\User\RecordController;
use App\Apps\CmsproOrdersign\Controllers\User\StatisticsController;

// 公开路由（无需登录）：登录页、登录/注册 API
Route::get('/checkin/login', [CheckInController::class, 'showLogin']);
Route::post('/checkin/api/login', [CheckInController::class, 'apiLogin']);
Route::post('/checkin/api/register', [CheckInController::class, 'apiRegister']);

// 受保护路由（需登录）：签到页、签到 API、记录、统计
Route::get('/checkin', [CheckInController::class, 'index']);
Route::post('/checkin/api/logout', [CheckInController::class, 'apiLogout']);
Route::get('/checkin/api/current-user', [CheckInController::class, 'apiCurrentUser']);
Route::post('/checkin/api/sign', [CheckInController::class, 'apiQuickSign']);
Route::get('/checkin/api/current-meal', [CheckInController::class, 'apiCurrentMeal']);
Route::get('/checkin/api/today-status', [CheckInController::class, 'apiTodayStatus']);

Route::get('/my-records', [RecordController::class, 'index']);
Route::get('/my-records/api/list', [RecordController::class, 'apiList']);

Route::get('/statistics', [StatisticsController::class, 'index']);
Route::get('/statistics/api/today', [StatisticsController::class, 'apiToday']);
