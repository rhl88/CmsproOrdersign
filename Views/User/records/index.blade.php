<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>我的签到记录</title>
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
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header h1 { font-size: 18px; }
        .filter-bar {
            background: #fff;
            padding: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
            border-bottom: 1px solid #eee;
        }
        .filter-bar input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            min-width: 0;
        }
        .filter-bar button {
            padding: 8px 16px;
            background: #667eea;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .filter-bar button:active { transform: scale(0.97); }
        .container { padding: 15px; max-width: 600px; margin: 0 auto; }
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        .summary-item {
            background: #fff;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }
        .summary-item .num {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }
        .summary-item .label {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
        }
        .record-list { }
        .record-item {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }
        .record-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .record-info {
            flex: 1;
            min-width: 0;
        }
        .record-info .meal-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 3px;
        }
        .record-info .record-detail {
            font-size: 13px;
            color: #999;
        }
        .record-status {
            text-align: right;
            flex-shrink: 0;
        }
        .status-tag {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
        }
        .status-tag.normal {
            background: #f6ffed;
            color: #52c41a;
        }
        .status-tag.late {
            background: #fff2f0;
            color: #ff4d4f;
        }
        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .empty i {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .empty div { font-size: 14px; }
        .pagination {
            text-align: center;
            padding: 15px;
            color: #999;
            font-size: 14px;
        }
        .pagination button {
            padding: 6px 12px;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 6px;
            margin: 0 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
        .bottom-nav a.active { color: #667eea; }
        .bottom-nav a i {
            display: block;
            font-size: 22px;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>我的签到记录</h1>
</div>

<div class="filter-bar">
    <input type="date" id="startDate" value="{{ date('Y-m-01') }}">
    <input type="date" id="endDate" value="{{ date('Y-m-t') }}">
    <button id="searchBtn">查询</button>
</div>

<div class="container">
    <div class="summary">
        <div class="summary-item">
            <div class="num" id="totalCount">0</div>
            <div class="label">总次数</div>
        </div>
        <div class="summary-item">
            <div class="num" id="normalCount">0</div>
            <div class="label">正常</div>
        </div>
        <div class="summary-item">
            <div class="num" id="lateCount">0</div>
            <div class="label">超时</div>
        </div>
    </div>

    <div class="record-list" id="recordList">
        <div class="empty">
            <i class="fa fa-spinner fa-spin"></i>
            <div>加载中...</div>
        </div>
    </div>

    <div class="pagination" id="pagination"></div>
</div>

<div class="bottom-nav">
    <a href="{{ $appBase }}/checkin">
        <i class="fa fa-check-circle"></i>
        <span>签到</span>
    </a>
    <a href="{{ $appBase }}/my-records" class="active">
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

function appUrl(path) {
    return APP_BASE + path;
}

var currentPage = 1;
var pageSize = 20;

function getMealColor(code) {
    var colors = {
        'breakfast': { bg: '#f5a623', icon: 'fa fa-coffee' },
        'lunch': { bg: '#4a90d9', icon: 'fa fa-cutlery' },
        'dinner': { bg: '#9b59b6', icon: 'fa fa-moon-o' }
    };
    return colors[code] || { bg: '#667eea', icon: 'fa fa-circle' };
}

function loadRecords(page) {
    page = page || 1;
    currentPage = page;

    var startDate = document.getElementById('startDate').value;
    var endDate = document.getElementById('endDate').value;

    var params = new URLSearchParams({
        start_date: startDate,
        end_date: endDate,
        page_size: pageSize
    });

    fetch(appUrl('/my-records/api/list?' + params.toString()), {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            renderRecords(res.data);
        } else {
            showError();
        }
    })
    .catch(function() { showError(); });
}

function renderRecords(data) {
    var list = data.items || [];
    var pagination = data.pagination || {};

    if (list.length === 0) {
        document.getElementById('recordList').innerHTML = '<div class="empty">' +
            '<i class="fa fa-inbox"></i>' +
            '<div>暂无签到记录</div>' +
        '</div>';
        document.getElementById('pagination').innerHTML = '';
        updateSummary([]);
        return;
    }

    var html = '';
    var normalCount = 0;
    var lateCount = 0;

    list.forEach(function(item) {
        var mealInfo = getMealColor(item.meal_type);
        var isLate = item.is_late == 1;
        if (isLate) lateCount++; else normalCount++;

        html += '<div class="record-item">' +
            '<div class="record-icon" style="background: ' + mealInfo.bg + ';">' +
                '<i class="fa ' + mealInfo.icon + '"></i>' +
            '</div>' +
            '<div class="record-info">' +
                '<div class="meal-name">' + item.meal_name + '</div>' +
                '<div class="record-detail">' + item.sign_date + ' ' + item.sign_time + '</div>' +
            '</div>' +
            '<div class="record-status">' +
                '<span class="status-tag ' + (isLate ? 'late' : 'normal') + '">' + (isLate ? '超时' : '正常') + '</span>' +
            '</div>' +
        '</div>';
    });

    document.getElementById('recordList').innerHTML = html;
    updateSummary(list, normalCount, lateCount);
    renderPagination(pagination);
}

function updateSummary(list, normalCount, lateCount) {
    var total = list.length || 0;
    document.getElementById('totalCount').textContent = total;
    document.getElementById('normalCount').textContent = normalCount || 0;
    document.getElementById('lateCount').textContent = lateCount || 0;
}

function renderPagination(pagination) {
    var html = '';
    if (pagination.page > 1) {
        html += '<button onclick="loadRecords(' + (pagination.page - 1) + ')">上一页</button>';
    }
    html += '<span>第 ' + pagination.page + ' / ' + pagination.total_pages + ' 页</span>';
    if (pagination.page < pagination.total_pages) {
        html += '<button onclick="loadRecords(' + (pagination.page + 1) + ')">下一页</button>';
    }
    document.getElementById('pagination').innerHTML = html;
}

function showError() {
    document.getElementById('recordList').innerHTML = '<div class="empty">' +
        '<i class="fa fa-exclamation-circle"></i>' +
        '<div>加载失败，请重试</div>' +
    '</div>';
}

document.getElementById('searchBtn').addEventListener('click', function() {
    loadRecords(1);
});

loadRecords(1);
</script>
</body>
</html>
