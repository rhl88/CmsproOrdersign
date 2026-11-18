<?php

namespace App\Apps\CmsproOrdersign\Tests\Feature;

use App\Apps\CmsproOrdersign\ServiceProvider as OrderSignServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * 子域名与路径前缀双模式访问测试
 *
 * 验证：
 * 1. 路径前缀根路径（/user/cmspro/ordersign）可直接进入应用（未登录跳登录页）
 * 2. 路径前缀根路径已登录时直接进入签到主页
 * 3. 登录页为公开路由，可直接访问（不触发认证拦截）
 * 4. 受保护页面未登录时重定向到应用登录页
 * 5. 子域名根路径（chi.cmspro.com/）可直接进入应用（未登录跳子域名登录页）
 */
class DomainAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // 模拟后台「访问设置」配置：子域名绑定 + 路径前缀
        $groupId = DB::table('config_groups')->insertGetId([
            'name' => '访问设置',
            'code' => 'access_settings',
            'app_id' => 'cmspro.ordersign',
        ]);

        DB::table('config_items')->insert([
            ['group_id' => $groupId, 'name' => '访问模式', 'code' => 'app_cmspro_ordersign_access_mode', 'value' => 'domain', 'type' => 'select', 'status' => 1],
            ['group_id' => $groupId, 'name' => '绑定域名', 'code' => 'app_cmspro_ordersign_access_domain', 'value' => 'chi.cmspro.com', 'type' => 'text', 'status' => 1],
            ['group_id' => $groupId, 'name' => '路径前缀', 'code' => 'app_cmspro_ordersign_access_path', 'value' => 'user/cmspro/ordersign', 'type' => 'text', 'status' => 1],
        ]);

        // 手动注册并显式触发 boot，确保应用路由（子域名与路径前缀）此刻已注册
        if (!$this->app->providerIsLoaded(OrderSignServiceProvider::class)) {
            $provider = new OrderSignServiceProvider($this->app);
            $this->app->register($provider);
            $provider->boot();
        }
    }

    /**
     * 路径前缀根路径，未登录时重定向到应用登录页
     */
    public function test_path_root_redirects_to_login_when_not_logged_in()
    {
        $this->get('/user/cmspro/ordersign')
            ->assertRedirect('/user/cmspro/ordersign/checkin/login');
    }

    /**
     * 路径前缀根路径，已登录时重定向到签到主页
     */
    public function test_path_root_redirects_to_checkin_when_logged_in()
    {
        $this->withSession(['ordersign_user_id' => 1])
            ->get('/user/cmspro/ordersign')
            ->assertRedirect('/user/cmspro/ordersign/checkin');
    }

    /**
     * 登录页为公开路由，未登录时可直接访问
     */
    public function test_login_page_is_publicly_accessible()
    {
        $this->get('/user/cmspro/ordersign/checkin/login')
            ->assertOk()
            ->assertSee('订餐签到');
    }

    /**
     * 受保护签到页，未登录时重定向到应用登录页
     */
    public function test_checkin_page_redirects_to_login_when_not_logged_in()
    {
        $this->get('/user/cmspro/ordersign/checkin')
            ->assertRedirect('/user/cmspro/ordersign/checkin/login');
    }

    /**
     * 子域名根路径（chi.cmspro.com/），未登录时重定向到子域名登录页
     */
    public function test_domain_root_redirects_to_login_when_not_logged_in()
    {
        $this->withServerVariables(['HTTP_HOST' => 'chi.cmspro.com'])
            ->get('http://chi.cmspro.com/')
            ->assertRedirect('http://chi.cmspro.com/checkin/login');
    }

    /**
     * 子域名根路径，已登录时重定向到签到主页
     */
    public function test_domain_root_redirects_to_checkin_when_logged_in()
    {
        $this->withSession(['ordersign_user_id' => 1])
            ->withServerVariables(['HTTP_HOST' => 'chi.cmspro.com'])
            ->get('http://chi.cmspro.com/')
            ->assertRedirect('http://chi.cmspro.com/checkin');
    }
}