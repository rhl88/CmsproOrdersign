<?php

namespace App\Apps\CmsproOrdersign;

use App\Apps\CmsproOrdersign\Controllers\User\CheckInController;
use App\Models\ConfigItem;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

/**
 * 订餐签到应用 · 服务提供者
 *
 * 负责注册路由、加载视图、合并配置。
 * 支持两种访问模式：路径前缀模式（默认）、子域名绑定模式
 */
class ServiceProvider extends BaseServiceProvider
{
    private const APP_PATH = 'app/Apps/CmsproOrdersign';
    private const APP_ID = 'cmspro.ordersign';
    private const CONFIG_KEY = 'apps.cmspro.ordersign';
    private const VIEW_NAMESPACE = 'cmspro.ordersign';
    private const CONFIG_CODE_PREFIX = 'app_cmspro_ordersign_';

    public function register(): void
    {
        $this->mergeConfigFrom(
            base_path(self::APP_PATH . '/Config/ordersign.php'),
            self::CONFIG_KEY
        );
    }

    public function boot(): void
    {
        // 注册应用级前台认证中间件别名（子域名模式下自包含登录，避免跳转全局 /user/login）
        $this->app['router']->aliasMiddleware('ordersign.auth', \App\Apps\CmsproOrdersign\Middleware\FrontAuthMiddleware::class);

        $this->registerRoutes();
        $this->loadViews();
    }

    protected function registerRoutes(): void
    {
        Route::prefix('admin/cmspro/ordersign')
            ->middleware(['web', 'auth:admin', 'permission:admin'])
            ->name('cmspro.ordersign.admin.')
            ->group(base_path(self::APP_PATH . '/Routes/admin.php'));

        $this->registerUserRoutes();
    }

    /**
     * 注册用户端路由（子域名与路径前缀相互兼容）
     *
     * 无论 access_mode 配置为 domain 还是 path，均同时注册子域名路由和路径路由，
     * 确保两种访问方式都能正常访问应用。
     */
    protected function registerUserRoutes(): void
    {
        $accessMode = $this->getConfigValue('access_mode', 'path');
        $domainConfig = $this->getConfigValue('access_domain', '');
        $path = $this->getConfigValue('access_path', 'user/cmspro/ordersign');

        // 1. 子域名路由：配置了绑定域名时注册（domain 模式或 path 模式均注册）
        if ($domainConfig !== '') {
            $domains = array_filter(array_map('trim', explode(',', $domainConfig)));

            foreach ($domains as $domain) {
                // 子域名根路径：直接访问子域名（如 chi.cmspro.com）即可进入应用
                Route::domain($domain)
                    ->middleware(['web', 'ordersign.auth'])
                    ->get('/', [CheckInController::class, 'home']);

                Route::domain($domain)
                    ->middleware(['web', 'ordersign.auth'])
                    ->name('cmspro.ordersign.user.')
                    ->group(base_path(self::APP_PATH . '/Routes/user.php'));
            }
        }

        // 2. 路径路由：始终注册，保证路径访问兼容
        Route::prefix($path)
            ->middleware(['web', 'ordersign.auth'])
            ->name('cmspro.ordersign.user.')
            ->group(base_path(self::APP_PATH . '/Routes/user.php'));

        // 路径前缀根路径：直接访问 access_path（如 /user/cmspro/ordersign）即可进入应用
        Route::get($path)
            ->middleware(['web', 'ordersign.auth'])
            ->uses([CheckInController::class, 'home']);
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path(self::APP_PATH . '/Views'),
            self::VIEW_NAMESPACE
        );
    }

    /**
     * 获取应用前台基础路径（兼容子域名与路径前缀模式）
     *
     * 根据当前请求路径动态判断：
     * - 路径前缀模式（/user/cmspro/ordersign/...）：返回路径前缀
     * - 子域名模式（/checkin/...）：返回空字符串（路由注册在子域名根路径）
     * 供前端 JS 拼接 API 路径和登录跳转使用。
     */
    public static function getAppBase(): string
    {
        try {
            $path = trim((string) request()->path(), '/');

            // 当前请求是路径前缀模式（以 user/cmspro/ordersign 开头）
            if (str_starts_with($path, 'user/cmspro/ordersign')) {
                return '/user/cmspro/ordersign';
            }

            // 子域名模式（请求路径为 /checkin/... 等）
            return '';
        } catch (\Throwable $e) {
            return '/user/cmspro/ordersign';
        }
    }

    /**
     * 从数据库读取配置值
     */
    protected function getConfigValue(string $name, string $default = ''): string
    {
        try {
            $value = ConfigItem::where('code', self::CONFIG_CODE_PREFIX . $name)->value('value');
            return ($value === null || $value === '') ? $default : (string) $value;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
