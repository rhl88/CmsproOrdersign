# 订餐签到 · 特性清单

> 版本：1.0.1 | 更新日期：2026-08-20
> 应用版本：1.0.1 | 应用 ID：`cmspro.ordersign`

> 本文档系统整理 CmsPro v5 应用开发框架的全部应用特性，并标注本应用中的对应实现位置。

---

## 一、应用体系架构
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 1 | 目录隔离 | 应用代码统一存放在 `app/Apps/CmsproOrdersign/` 下 | `app/Apps/CmsproOrdersign/` |
| 2 | 命名空间隔离 | 命名空间为 `App\Apps\CmsproOrdersign` | `App\Apps\CmsproOrdersign\*` |
| 3 | 数据库隔离 | 应用表统一以 `app_cmspro_ordersign_` 为前缀 | `app_cmspro_ordersign_*` |
| 4 | 视图隔离 | 视图命名空间为 `cmspro.ordersign` | `cmspro.ordersign::Admin.*` |
| 5 | 配置隔离 | 配置项 code 以 `app_cmspro_ordersign_` 为前缀 | `Config/ordersign.php` |

## 二、三终端覆盖
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 6 | 后台管理端（admin） | 中间件 `['web','auth:admin','permission:admin']` | `Routes/admin.php` / `Controllers/Admin/` |
| 7 | 用户中心端（user） | 中间件 `['web','auth:web']`，Session 登录 | `Routes/user.php` / `Controllers/User/` |

## 三、路由系统
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 8 | 路由前缀规范 | 后台 `/admin/cmspro/ordersign`、用户端 `/user/cmspro/ordersign` | `ServiceProvider::registerRoutes()` |
| 9 | 路由文件拆分 | `admin.php`（后台）、`user.php`（用户端） | `Routes/` |
| 10 | API 响应格式 | 统一使用 `ApiResponse::success()` / `ApiResponse::error()` | 所有控制器方法 |

## 四、数据层
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 11 | 模型继承 BaseModel | 自动处理日期序列化（Y-m-d H:i:s） | `Models/OrdersignUser.php` 等 |
| 12 | 迁移幂等性 | `up()` 使用 `Schema::hasTable()` 检查，`down()` 使用 `Schema::dropIfExists()` | `Migrations/*.php` |
| 13 | 字段备注 | 所有表和字段添加中文备注 | 所有迁移文件 |
| 14 | 时间字段规范 | 使用 `create_time` / `update_time`，格式 `Y-m-d H:i:s` | 所有模型 |
| 15 | Service 业务层 | 核心业务逻辑封装在 `OrderSignService` 中 | `Services/OrderSignService.php` |

## 五、配置系统
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 16 | 配置组声明 | `meal_config`（餐别时间）、`sign_config`（签到通用配置） | `manifest.json` |
| 17 | 配置三向同步 | Install.php 以 manifest 为基准同步配置项 | `Install::seedDefaultConfigs()` |
| 18 | 配置读取 | Service 层通过缓存读取配置值 | `OrderSignService::getConfigValue()` |

## 六、权限系统
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 19 | 权限声明 | 签到记录查看/管理、餐别设置、统计查看 | `manifest.json` → `permissions` |
| 20 | 中间件保护 | 后台路由需 `auth:admin` + `permission:admin` | `ServiceProvider::registerRoutes()` |

## 七、签到业务逻辑
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 21 | 餐别时间判断 | 根据当前时间自动判断所属餐别 | `OrderSignService::getCurrentMeal()` |
| 22 | 签到防重复 | 同一用户同一餐别当天不可重复签到 | `OrderSignService::signIn()` |
| 23 | 超时标记 | 超过餐别结束时间签到自动标记为超时 | `OrderSignService::signIn()` |
| 24 | 跨餐别签到 | 后台可配置是否允许跨餐别签到 | `OrderSignService::getConfigValue()` |
| 25 | Session 登录 | 用户端使用 Session 保持登录状态 | 用户端控制器 |
| 26 | 响应式设计 | 用户端页面兼容手机端 | `Views/User/` |

## 八、菜单系统
| # | 特性 | 说明 | 实现位置 |
|---|------|------|---------|
| 27 | 后台菜单 | 签到记录、餐别设置、统计报表 | `manifest.json` → `menus` |
| 28 | 用户端菜单 | 快速签到、我的记录 | `manifest.json` → `user_menus` |

## 九、版本历史
| 版本 | 日期 | 说明 |
|------|------|------|
| 1.0.1 | 2026-08-20 | 子域名与路径前缀双模式兼容：直接访问子域名根路径与路径前缀根路径即进入应用 |
| 1.0.0 | 2026-08-20 | 初始版本：订餐签到核心功能 |
