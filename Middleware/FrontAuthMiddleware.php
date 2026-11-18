<?php

namespace App\Apps\CmsproOrdersign\Middleware;

use App\Apps\CmsproOrdersign\ServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * 订餐签到应用 · 前台认证中间件
 *
 * 用户端登录状态保存在应用自有 Session（ordersign_user_id），不走全局 auth('web')。
 * 子域名模式下应用必须自包含，未登录时跳转到应用自己的登录页，
 * 而非触发全局 AuthenticationException（会跳转到 /user/login，子域名上被 catch-all 拦截返回 404）。
 */
class FrontAuthMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        // 公开路由（登录页、登录/注册 API）直接放行，避免死循环重定向
        if ($this->isPublicRequest($request)) {
            return $next($request);
        }

        // 已登录（应用自有 Session 存在用户标识）则放行
        if (Session::has('ordersign_user_id')) {
            return $next($request);
        }

        // JSON/AJAX 请求返回 401，跳转交给前端处理
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'code' => 40003,
                'message' => '登录已过期，请重新登录',
                'data' => null,
            ], 401);
        }

        // 页面请求重定向到应用自己的登录页
        // 根据当前请求路径判断访问模式：
        // - 路径前缀模式（/user/cmspro/ordersign/...）：跳转到路径模式的登录页
        // - 子域名模式（/checkin/...）：跳转到子域名登录页
        $path = $request->path();
        if (str_starts_with($path, 'user/cmspro/ordersign')) {
            return redirect()->guest('/user/cmspro/ordersign/checkin/login');
        }

        return redirect()->guest(ServiceProvider::getAppBase() . '/checkin/login');
    }

    /**
     * 是否为公开路由（登录页、登录/注册 API）
     *
     * 兼容子域名模式（/checkin/login）与路径前缀模式（/user/cmspro/ordersign/checkin/login），
     * 统一按路径结尾匹配。
     */
    protected function isPublicRequest(Request $request): bool
    {
        $path = trim($request->path(), '/');

        return str_ends_with($path, 'checkin/login')
            || str_ends_with($path, 'checkin/api/login')
            || str_ends_with($path, 'checkin/api/register');
    }
}