<?php

use Illuminate\Support\Facades\Route;
use App\Apps\CmsproOrdersign\Controllers\Admin\RecordController;
use App\Apps\CmsproOrdersign\Controllers\Admin\MealController;
use App\Apps\CmsproOrdersign\Controllers\Admin\StatisticsController;

Route::get('/records', [RecordController::class, 'index']);
Route::get('/records/api/list', [RecordController::class, 'apiList']);
Route::get('/records/api/{id}', [RecordController::class, 'apiDetail']);
Route::post('/records/api/{id}/delete', [RecordController::class, 'apiDelete']);
Route::post('/records/api/batch-delete', [RecordController::class, 'apiBatchDelete']);
Route::post('/records/api/{id}/cancel', [RecordController::class, 'apiCancel']);

Route::get('/meals', [MealController::class, 'index']);
Route::get('/meals/api/list', [MealController::class, 'apiList']);
Route::post('/meals/api/store', [MealController::class, 'apiStore']);
Route::put('/meals/api/{id}/update', [MealController::class, 'apiUpdate']);
Route::delete('/meals/api/{id}/delete', [MealController::class, 'apiDelete']);
Route::post('/meals/api/{id}/toggle', [MealController::class, 'apiToggleStatus']);

Route::get('/statistics', [StatisticsController::class, 'index']);
Route::get('/statistics/api/overview', [StatisticsController::class, 'apiOverview']);
Route::get('/statistics/api/trend', [StatisticsController::class, 'apiDailyTrend']);
