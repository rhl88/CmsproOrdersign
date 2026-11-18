# 订餐签到 · 使用指南

> 版本：1.0.1 | 更新日期：2026-08-20
> 应用版本：1.0.1 | 应用 ID：`cmspro.ordersign`

> 本指南帮助开发者快速安装、运行和验证订餐签到应用。

---

## 一、环境要求
| 项目 | 要求 |
|------|------|
| PHP | >= 8.3 |
| CmsPro | >= 5.0.0 |
| 数据库 | MySQL 5.7+ / MariaDB 10.3+ |
| Web 服务器 | Nginx / Apache |

## 二、安装
### 2.1 通过后台应用市场安装
1. 登录管理后台
2. 进入「应用市场」
3. 找到「订餐签到」应用，点击安装
4. 安装完成后启用应用

### 2.2 手动安装
将应用目录放置在 `app/Apps/CmsproOrdersign/` 下，然后在后台应用管理中扫描安装。

### 2.3 验证安装
安装后自动生成的数据检查项：

| 数据表 | 说明 |
|--------|------|
| `app_cmspro_ordersign_users` | 用户表，初始为空 |
| `app_cmspro_ordersign_records` | 签到记录表，初始为空 |
| `app_cmspro_ordersign_meals` | 餐别配置表，预置3条数据（早/午/晚餐） |

## 三、功能验证
### 3.1 后台管理端
| 页面 | URL | 验证要点 |
|------|-----|---------|
| 签到记录 | `/admin/cmspro/ordersign/records` | 可查看、搜索、取消、删除签到记录 |
| 餐别设置 | `/admin/cmspro/ordersign/meals` | 可配置餐别名称、签到时间、图标、颜色 |
| 统计报表 | `/admin/cmspro/ordersign/statistics` | 查看签到统计、趋势图表 |

### 3.2 用户端
| 页面 | URL | 验证要点 |
|------|-----|---------|
| 登录/注册 | `/user/cmspro/ordersign/checkin/login` | 首次使用需注册账号 |
| 快速签到 | `/user/cmspro/ordersign/checkin` | 自动识别当前餐别，一键签到 |
| 我的记录 | `/user/cmspro/ordersign/my-records` | 查看历史签到记录 |
| 统计 | `/user/cmspro/ordersign/statistics` | 查看今日餐别总统计 |

### 3.2.1 子域名访问（可选）

应用支持**子域名与路径前缀两种访问方式相互兼容**，可在后台「访问设置」中配置：

| 访问模式 | 用户端地址 | 说明 |
|---------|-----------|------|
| 路径前缀（默认） | 直接访问 `http://www.cmspro.com` → 登录页 `/checkin/login`、签到页 `/checkin`（根路径 `.../ordersign` 自动进入应用） | 开箱即用 |
| 子域名绑定 | 直接访问 `http://chi.cmspro.com` 即可进入应用（无需添加 `/checkin` 二级路径） | 需配置 `access_domain` 并在 DNS 添加解析 |

两种模式**同时生效**：即使配置为子域名模式，路径前缀方式仍可访问；反之亦然。应用已通过应用级认证中间件（`FrontAuthMiddleware`）实现子域名自包含登录，未登录时跳转到应用自己的登录页，不会触发全局 `/user/login` 跳转。访问**根路径**（子域名根 `/` 或路径前缀根 `.../ordersign`）时，应用会自动根据登录状态跳转：已登录进入签到主页、未登录进入登录页。

### 3.3 签到流程
1. 用户首次访问 → 注册账号（填写姓名、密码）
2. 注册成功 → 登录系统
3. 登录后 → 进入签到主页
4. 系统自动识别当前时间段对应的餐别
5. 点击「立即签到」按钮完成签到
6. 签到成功 → 可在「我的记录」页面查看

### 3.4 默认餐别时间
| 餐别 | 开始时间 | 结束时间 |
|------|---------|---------|
| 早餐 | 07:00 | 07:30 |
| 午餐 | 08:00 | 10:00 |
| 晚餐 | 14:00 | 17:00 |

> 以上时间可在后台「餐别设置」中修改。

### 3.5 配置项
| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| `breakfast_start` | 早餐开始时间 | 07:00 |
| `breakfast_end` | 早餐结束时间 | 07:30 |
| `lunch_start` | 午餐开始时间 | 08:00 |
| `lunch_end` | 午餐结束时间 | 10:00 |
| `dinner_start` | 晚餐开始时间 | 14:00 |
| `dinner_end` | 晚餐结束时间 | 17:00 |
| `allow_cross_meal` | 允许跨餐别签到 | 关闭 |
| `require_password` | 签到需密码验证 | 开启 |
| `keep_login_days` | 保持登录天数 | 999 |

## 四、卸载验证
卸载后数据清理检查项：

| 检查项 | 预期结果 |
|--------|---------|
| `app_cmspro_ordersign_users` 表 | 已删除 |
| `app_cmspro_ordersign_records` 表 | 已删除 |
| `app_cmspro_ordersign_meals` 表 | 已删除 |
| 应用配置项 | 已清理 |
| 迁移记录 | 已清理 |

## 五、目录结构
```
app/Apps/CmsproOrdersign/
├── manifest.json                    # 应用声明
├── ServiceProvider.php               # 服务提供者
├── Install.php                       # 安装/卸载脚本
├── Config/
│   └── ordersign.php                 # 默认配置
├── Controllers/
│   ├── Admin/
│   │   ├── RecordController.php     # 签到记录管理
│   │   ├── MealController.php       # 餐别设置
│   │   └── StatisticsController.php  # 统计报表
│   └── User/
│       ├── CheckInController.php    # 签到控制器
│       └── RecordController.php      # 用户记录
├── Models/
│   ├── OrdersignUser.php            # 用户模型
│   ├── OrdersignRecord.php          # 签到记录模型
│   └── OrdersignMeal.php            # 餐别配置模型
├── Services/
│   └── OrderSignService.php          # 业务服务层
├── Migrations/
│   ├── 2026_08_20_000001_*.php      # 用户表
│   ├── 2026_08_20_000002_*.php      # 签到记录表
│   └── 2026_08_20_000003_*.php      # 餐别配置表
├── Routes/
│   ├── admin.php                     # 后台路由
│   └── user.php                      # 用户端路由
├── Views/
│   ├── Admin/
│   │   ├── records/index.blade.php   # 签到记录页
│   │   ├── meals/index.blade.php     # 餐别设置页
│   │   └── statistics/index.blade.php # 统计报表页
│   └── User/
│       ├── checkin/
│       │   ├── index.blade.php       # 签到主页
│       │   └── login.blade.php       # 登录/注册页
│       └── records/
│           └── index.blade.php       # 我的记录页
└── doc/
    ├── CmsPro-订餐签到-特性清单.md
    ├── CmsPro-订餐签到-使用指南.md
    └── CmsPro-订餐签到-扩展指南.md
```

## 六、常见问题
### Q1: 签到时提示「当前不在签到时间段」？
A: 请在后台「餐别设置」中检查餐别时间配置，或开启「允许跨餐别签到」配置。

### Q2: 如何新增餐别类型？
A: 在后台「餐别设置」页面点击「新增餐别」，填写餐别编码（唯一）、名称、时间等信息。

### Q3: 用户登录状态能保持多久？
A: 默认 999 天，可在后台配置项中修改 `keep_login_days`。

### Q4: 如何兼容手机端？
A: 用户端页面已做响应式设计，直接用手机浏览器访问即可，无需额外设置。

## 七、版本历史
| 版本 | 日期 | 说明 |
|------|------|------|
| 1.0.1 | 2026-08-20 | 子域名与路径前缀双模式兼容：直接访问子域名根路径（`chi.cmspro.com`）或路径前缀根路径即进入应用；修复应用级认证中间件误用全局认证的问题 |
| 1.0.0 | 2026-08-20 | 初始版本 |
