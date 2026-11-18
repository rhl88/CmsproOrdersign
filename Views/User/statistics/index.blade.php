<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>统计</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            padding-bottom: 60px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            font-size: 18px;
            font-weight: 600;
        }
        .header .logout {
            color: #fff;
            background: rgba(255,255,255,0.2);
            border: none;
            padding: 5px 12px;
            border-radius: 15px;
            cursor: pointer;
            font-size: 13px;
        }
        .container {
            padding: 15px;
            max-width: 600px;
            margin: 0 auto;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .card-title i {
            margin-right: 8px;
            color: #667eea;
        }
        .stat-overview {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .stat-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .stat-item .number {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-item .label {
            font-size: 13px;
            color: #999;
            margin-top: 5px;
        }
        .meal-stats {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .meal-stat-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .meal-stat-item .meal-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-right: 12px;
            font-size: 20px;
            color: #fff;
        }
        .meal-stat-item .meal-info {
            flex: 1;
        }
        .meal-stat-item .meal-name {
            font-size: 14px;
            font-weight: 600;
        }
        .meal-stat-item .meal-time {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
        }
        .meal-stat-item .meal-count {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }
        .meal-stat-item .meal-count .unit {
            font-size: 12px;
            color: #999;
            font-weight: normal;
        }
        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: #999;
        }
        .empty-state .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            display: flex;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }
        .bottom-nav a {
            flex: 1;
            text-align: center;
            padding: 12px 0;
            color: #999;
            text-decoration: none;
            font-size: 12px;
        }
        .bottom-nav a.active {
            color: #667eea;
        }
        .bottom-nav a i {
            display: block;
            font-size: 22px;
            margin-bottom: 3px;
        }
        .loading {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>统计</h1>
    <button class="logout" id="logoutBtn">退出</button>
</div>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fa fa-bar-chart"></i>今日概览</div>
        <div class="stat-overview" id="todayOverview">
            <div class="loading">加载中...</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><i class="fa fa-cutlery"></i>餐别统计</div>
        <div class="meal-stats" id="mealStats">
            <div class="loading">加载中...</div>
        </div>
    </div>
</div>

<div class="bottom-nav">
    <a href="{{ $appBase }}/checkin">
        <i class="fa fa-check-circle"></i>
        <span>签到</span>
    </a>
    <a href="{{ $appBase }}/my-records">
        <i class="fa fa-history"></i>
        <span>记录</span>
    </a>
    <a href="{{ $appBase }}/statistics" class="active">
        <i class="fa fa-bar-chart"></i>
        <span>统计</span>
    </a>
</div>

<script>
var CSRF_TOKEN = '{{ csrf_token() }}';
var APP_BASE = '{{ $appBase ?? '' }}';

function appUrl(path) {
    return APP_BASE + path;
}

function showToast(message, duration) {
    duration = duration || 2000;
    var toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.8);color:#fff;padding:12px 24px;border-radius:8px;z-index:9999;font-size:14px;';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(function() { toast.remove(); }, 300);
    }, duration);
}

function checkLogin() {
    fetch(appUrl('/checkin/api/current-user'), {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code !== 0) {
            window.location.href = appUrl('/checkin/login');
            return null;
        }
        return res.data;
    })
    .catch(function() {
        window.location.href = appUrl('/checkin/login');
        return null;
    });
}

function loadStatistics() {
    fetch(appUrl('/statistics/api/today'), {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            renderOverview(res.data);
            renderMealStats(res.data.meal_stats || []);
        }
    })
    .catch(function() {
        showToast('加载失败', 2500);
    });
}

function renderOverview(data) {
    var container = document.getElementById('todayOverview');
    container.innerHTML = 
        '<div class="stat-item">' +
            '<div class="number">' + (data.total_records || 0) + '</div>' +
            '<div class="label">签到次数</div>' +
        '</div>' +
        '<div class="stat-item">' +
            '<div class="number">' + (data.active_users || 0) + '</div>' +
            '<div class="label">签到人数</div>' +
        '</div>';
}

function renderMealStats(mealStats) {
    var container = document.getElementById('mealStats');
    
    if (!mealStats || mealStats.length === 0) {
        container.innerHTML = '<div class="empty-state"><div class="icon">🍽️</div><div>暂无餐别数据</div></div>';
        return;
    }

    var html = '';
    mealStats.forEach(function(meal) {
        var color = meal.code === 'breakfast' ? '#f5a623' : 
                   (meal.code === 'lunch' ? '#4a90d9' : 
                   (meal.code === 'dinner' ? '#9b59b6' : '#667eea'));
        html += '<div class="meal-stat-item">' +
            '<div class="meal-icon" style="background: ' + color + ';">' +
                '<i class="' + (meal.icon || 'fa fa-cutlery') + '"></i>' +
            '</div>' +
            '<div class="meal-info">' +
                '<div class="meal-name">' + meal.name + '</div>' +
                '<div class="meal-time">' + (meal.time_range || '') + '</div>' +
            '</div>' +
            '<div class="meal-count">' +
                (meal.count || 0) + '<span class="unit"> 次</span>' +
            '</div>' +
        '</div>';
    });
    container.innerHTML = html;
}

document.getElementById('logoutBtn').addEventListener('click', function() {
    if (confirm('确定要退出登录吗？')) {
        fetch(appUrl('/checkin/api/logout'), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            credentials: 'same-origin'
        })
        .then(function() {
            window.location.href = appUrl('/checkin/login');
        });
    }
});

checkLogin();
loadStatistics();
</script>
</body>
</html>
