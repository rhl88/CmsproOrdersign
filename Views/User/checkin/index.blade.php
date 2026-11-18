<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>订餐签到</title>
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
        .header .user-info {
            font-size: 14px;
            opacity: 0.9;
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
        .current-meal {
            text-align: center;
            padding: 25px 15px;
        }
        .current-meal .meal-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .current-meal .meal-time {
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .current-meal .meal-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .sign-btn {
            width: 100%;
            max-width: 280px;
            padding: 18px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .sign-btn:active {
            transform: scale(0.97);
        }
        .sign-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .no-meal-tip {
            text-align: center;
            color: #999;
            padding: 20px;
        }
        .no-meal-tip .tip-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .meal-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .meal-item {
            text-align: center;
            padding: 15px 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            border: 2px solid transparent;
        }
        .meal-item.active {
            border-color: currentColor;
            transform: scale(1.05);
        }
        .meal-item.signed {
            opacity: 0.6;
        }
        .meal-item.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        .meal-item.can-sign {
            cursor: pointer;
            border: 2px solid currentColor;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .meal-item .meal-icon {
            font-size: 28px;
            margin-bottom: 5px;
        }
        .meal-item .meal-name {
            font-size: 14px;
            font-weight: 600;
        }
        .meal-item .meal-status {
            font-size: 12px;
            margin-top: 3px;
        }
        .meal-item .check-mark {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #52c41a;
            color: #fff;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .input-group {
            margin-top: 15px;
        }
        .input-group textarea {
            width: 100%;
            min-height: 60px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
        }
        .input-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .status-list {
            margin-top: 10px;
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-item .meal-info {
            display: flex;
            align-items: center;
        }
        .status-item .meal-info i {
            margin-right: 8px;
            font-size: 16px;
        }
        .status-item .status-tag {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
        }
        .status-tag.signed {
            background: #f6ffed;
            color: #52c41a;
        }
        .status-tag.unsigned {
            background: #f5f5f5;
            color: #999;
        }
        .status-tag.late {
            background: #fff2f0;
            color: #ff4d4f;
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
        .toast {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 9999;
            font-size: 14px;
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @media (max-width: 480px) {
            .meal-list { grid-template-columns: repeat(3, 1fr); }
            .sign-btn { padding: 16px 25px; font-size: 16px; }
        }
    </style>
</head>
<body>
<div class="header">
    <div>
        <h1>订餐签到</h1>
        <div class="user-info" id="userInfo">加载中...</div>
    </div>
    <button class="logout" id="logoutBtn">退出</button>
</div>

<div class="container">
    <div class="card current-meal" id="currentMealCard">
        <div id="currentMealContent">
            <div class="no-meal-tip">
                <div class="tip-icon"><i class="fa fa-clock-o"></i></div>
                <div>正在获取当前餐别...</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><i class="fa fa-clock-o"></i>签到时间</div>
        <div class="meal-list" id="mealList">
            <div style="text-align: center; color: #999; padding: 20px;">加载中...</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><i class="fa fa-calendar-check-o"></i>今日签到状态</div>
        <div class="status-list" id="statusList">
            <div style="text-align: center; color: #999; padding: 20px;">加载中...</div>
        </div>
    </div>
</div>

<div class="bottom-nav">
    <a href="{{ $appBase }}/checkin" class="active">
        <i class="fa fa-check-circle"></i>
        <span>签到</span>
    </a>
    <a href="{{ $appBase }}/my-records">
        <i class="fa fa-history"></i>
        <span>记录</span>
    </a>
    <a href="{{ $appBase }}/statistics">
        <i class="fa fa-bar-chart"></i>
        <span>统计</span>
    </a>
</div>

<script>
var CSRF_TOKEN = '{{ csrf_token() }}';
var APP_BASE = '{{ $appBase ?? '' }}';
var TODAY_STATUS = [];      // 今日各餐别签到状态
var currentMealCode = null; // 当前餐别 code

function appUrl(path) {
    return APP_BASE + path;
}

function showToast(message, duration) {
    duration = duration || 2000;
    var toast = document.createElement('div');
    toast.className = 'toast';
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
        document.getElementById('userInfo').textContent = res.data.name + (res.data.department ? ' · ' + res.data.department : '');
        return res.data;
    })
    .catch(function() {
        window.location.href = appUrl('/checkin/login');
        return null;
    });
}

function loadCurrentMeal() {
    fetch(appUrl('/checkin/api/current-meal'), {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            var data = res.data;
            renderCurrentMeal(data.current_meal);
            renderMealList(data.meals);
            updateCurrentBtnDisabled();
        }
    });
}

function renderCurrentMeal(meal) {
    var container = document.getElementById('currentMealContent');

    if (!meal) {
        container.innerHTML = '<div class="no-meal-tip">' +
            '<div class="tip-icon"><i class="fa fa-clock-o"></i></div>' +
            '<div>当前不在签到时间段</div>' +
            '<div style="font-size: 12px; margin-top: 5px;">请查看下方餐别时间</div>' +
        '</div>';
        return;
    }

    container.innerHTML = '<div class="meal-name" style="color: ' + (meal.color || '#667eea') + ';">' + meal.name + '</div>' +
        '<div class="meal-time">签到时间：' + meal.start_time + ' - ' + meal.end_time + '</div>' +
        '<button class="sign-btn" id="quickSignBtn" style="background: linear-gradient(135deg, ' + (meal.color || '#667eea') + ' 0%, ' + adjustColor(meal.color || '#667eea', -30) + ' 100%);">' +
            '立即签到 ' + meal.name +
        '</button>' +
        '<div class="input-group">' +
            '<textarea id="remarkInput" placeholder="备注（选填）"></textarea>' +
        '</div>';

    currentMealCode = meal.code;
    document.getElementById('quickSignBtn').addEventListener('click', function() {
        quickSign(meal.code);
    });
}

function renderMealList(meals) {
    var container = document.getElementById('mealList');
    
    // 过滤掉禁用的餐别
    var activeMeals = meals.filter(function(meal) {
        return meal.status == 1;
    });
    
    if (!activeMeals || activeMeals.length === 0) {
        container.innerHTML = '<div style="text-align: center; color: #999; padding: 20px;">暂无餐别配置</div>';
        return;
    }

    var html = '';
    activeMeals.forEach(function(meal) {
        var iconClass = meal.icon || 'fa fa-cutlery';
        var canSign = meal.is_active;
        var itemClass = 'meal-item' + (canSign ? ' can-sign' : ' disabled');
        html += '<div class="' + itemClass + '" data-code="' + meal.code + '" data-can-sign="' + (canSign ? '1' : '0') + '" style="color: ' + (meal.color || '#667eea') + ';">' +
            '<i class="' + iconClass + ' meal-icon"></i>' +
            '<div class="meal-name">' + meal.name + '</div>' +
            '<div class="meal-status">' + meal.start_time + ' - ' + meal.end_time + '</div>' +
        '</div>';
    });
    container.innerHTML = html;

    container.querySelectorAll('.meal-item').forEach(function(item) {
        item.addEventListener('click', function() {
            var canSign = item.dataset.canSign === '1';
            if (!canSign) {
                return;
            }
            var code = item.dataset.code;
            var meal = activeMeals.find(function(m) { return m.code === code; });
            if (meal) {
                quickSign(code);
            }
        });
    });
}

function loadTodayStatus() {
    fetch(appUrl('/checkin/api/today-status'), {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            TODAY_STATUS = res.data || [];
            renderStatusList(res.data);
            updateMealSignedStatus(res.data);
        }
    });
}

function renderStatusList(statuses) {
    var container = document.getElementById('statusList');
    if (!statuses || statuses.length === 0) {
        container.innerHTML = '<div style="text-align: center; color: #999; padding: 20px;">暂无数据</div>';
        return;
    }

    var html = '';
    statuses.forEach(function(s) {
        var statusClass = s.is_signed ? (s.is_late ? 'late' : 'signed') : 'unsigned';
        var statusText = s.is_signed ? (s.is_late ? '已签到·超时' : '已签到') : '未签到';
        html += '<div class="status-item">' +
            '<div class="meal-info">' +
                '<i class="fa fa-circle" style="font-size: 8px; color: ' + getMealColor(s.meal_code) + ';"></i>' +
                '<span>' + s.meal_name + '</span>' +
            '</div>' +
            '<div>' +
                (s.is_signed ? '<span style="font-size: 12px; color: #999; margin-right: 10px;">' + s.sign_time + '</span>' : '') +
                '<span class="status-tag ' + statusClass + '">' + statusText + '</span>' +
            '</div>' +
        '</div>';
    });
    container.innerHTML = html;
}

function updateMealSignedStatus(statuses) {
    statuses.forEach(function(s) {
        var item = document.querySelector('.meal-item[data-code="' + s.meal_code + '"]');
        if (item) {
            if (s.is_signed) {
                item.classList.add('signed');
                item.classList.remove('can-sign');
                item.classList.add('disabled');
                item.dataset.canSign = '0';
                if (!item.querySelector('.check-mark')) {
                    var check = document.createElement('div');
                    check.className = 'check-mark';
                    check.innerHTML = '<i class="fa fa-check" style="font-size: 10px;"></i>';
                    item.appendChild(check);
                }
            }
        }
    });
    // 同步刷新当前餐别快速签到按钮的禁用态
    updateCurrentBtnDisabled();
}

function quickSign(mealType) {
    var remarkEl = document.getElementById('remarkInput');
    var remark = remarkEl ? (remarkEl.value || '') : '';
    if (!remark) {
        remark = '';
    }

    fetch(appUrl('/checkin/api/sign'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify({
            meal_type: mealType,
            remark: remark || ''
        }),
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            showToast(res.message || '签到成功', 2000);
            loadTodayStatus();
            if (document.getElementById('remarkInput')) {
                document.getElementById('remarkInput').value = '';
            }
        } else {
            showToast(res.message || '签到失败', 2500);
        }
    })
    .catch(function() {
        showToast('网络错误', 2500);
    });
}

function updateCurrentBtnDisabled() {
    var btn = document.getElementById('quickSignBtn');
    if (!btn) {
        return;
    }
    var signed = currentMealCode && TODAY_STATUS.some(function(s) {
        return s.meal_code === currentMealCode && s.is_signed;
    });
    if (!btn.dataset.originalText) {
        btn.dataset.originalText = btn.textContent;
    }
    // 已签到则禁用快速签到按钮，避免重复点击
    btn.disabled = signed;
    btn.textContent = signed ? '今日已签到' : btn.dataset.originalText;
}

function getMealColor(code) {
    var colors = {
        'breakfast': '#f5a623',
        'lunch': '#4a90d9',
        'dinner': '#9b59b6'
    };
    return colors[code] || '#667eea';
}

function adjustColor(color, amount) {
    var hex = color.replace('#', '');
    var num = parseInt(hex, 16);
    var r = Math.min(255, Math.max(0, (num >> 16) + amount));
    var g = Math.min(255, Math.max(0, ((num >> 8) & 0x00FF) + amount));
    var b = Math.min(255, Math.max(0, (num & 0x0000FF) + amount));
    return '#' + (0x1000000 + (r << 16) + (g << 8) + b).toString(16).slice(1);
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
loadCurrentMeal();
loadTodayStatus();
</script>
</body>
</html>
