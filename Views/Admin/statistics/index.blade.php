<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>统计报表 - 订餐签到</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        .stat-card { background: #fff; border-radius: 8px; padding: 20px; text-align: center; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #1890ff; }
        .stat-card .label { color: #666; margin-top: 8px; }
        .stat-card.success .number { color: #52c41a; }
        .meal-stat { display: flex; align-items: center; margin: 10px 0; }
        .meal-stat .bar { height: 20px; border-radius: 4px; transition: width 0.3s; }
    </style>
</head>
<body>
<div class="pear-container">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form" id="searchForm">
                <div class="layui-form-item">
                    <div class="layui-inline">
                        <label class="layui-form-label">开始日期</label>
                        <div class="layui-input-inline">
                            <input type="text" name="start_date" id="startDate" class="layui-input" style="width: 150px;">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">结束日期</label>
                        <div class="layui-input-inline">
                            <input type="text" name="end_date" id="endDate" class="layui-input" style="width: 150px;">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn" id="searchBtn">
                            <i class="fa fa-search"></i> 查询
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 20px;" id="statGrid">
        <div class="stat-card">
            <div class="number" id="totalRecords">0</div>
            <div class="label">签到总次数</div>
        </div>
        <div class="stat-card success">
            <div class="number" id="activeUsers">0</div>
            <div class="label">签到总人数</div>
        </div>
    </div>

    <div class="layui-card">
        <div class="layui-card-header">今日签到统计</div>
        <div class="layui-card-body" id="mealStats">
            <div style="text-align: center; padding: 20px; color: #999;">加载中...</div>
        </div>
    </div>

    <div class="layui-card">
        <div class="layui-card-header">签到趋势（近30天）</div>
        <div class="layui-card-body">
            <table id="trendTable" lay-filter="trendTable"></table>
        </div>
    </div>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'layer', 'jquery', 'laydate'], function () {
    var table = layui.table, layer = layui.layer, $ = layui.jquery, laydate = layui.laydate;
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

    var API = {
        overview: '/admin/cmspro/ordersign/statistics/api/overview',
        trend: '/admin/cmspro/ordersign/statistics/api/trend'
    };

    laydate.render({ elem: '#startDate', type: 'date', value: '{{ date("Y-m-01") }}' });
    laydate.render({ elem: '#endDate', type: 'date', value: '{{ date("Y-m-t") }}' });

    // 今日签到统计：固定查询今天数据，不受日期筛选影响
    function loadTodayStats() {
        var today = '{{ date("Y-m-d") }}';
        $.get(API.overview, { start_date: today, end_date: today }, function(res) {
            if (res.code !== 0) return;

            var mealStats = res.data.meal_stats || [];
            var maxCount = 1;
            if (mealStats.length > 0) {
                maxCount = Math.max.apply(null, mealStats.map(function(m) { return m.count; })) || 1;
            }

            var mealHtml = '';
            mealStats.forEach(function(meal) {
                var percentage = (meal.count / maxCount * 100).toFixed(0);
                var color = meal.code === 'breakfast' ? '#f5a623' : (meal.code === 'lunch' ? '#4a90d9' : '#9b59b6');
                mealHtml += '<div class="meal-stat">' +
                    '<div style="width: 80px;">' + meal.name + '</div>' +
                    '<div style="flex: 1; background: #f5f5f5; border-radius: 4px; overflow: hidden;">' +
                        '<div class="bar" style="width: ' + percentage + '%; background: ' + color + ';"></div>' +
                    '</div>' +
                    '<div style="width: 80px; text-align: right; margin-left: 10px;">' + meal.count + ' 次</div>' +
                '</div>';
            });
            $('#mealStats').html(mealHtml || '<div style="text-align: center; padding: 20px; color: #999;">今日暂无签到</div>');
        });
    }

    function loadStats() {
        var params = {};
        $('#searchForm').serializeArray().forEach(function(item) {
            if (item.value) params[item.name] = item.value;
        });

        var mealList = [];

        $.get(API.overview, params, function(res) {
            if (res.code === 0) {
                var d = res.data;
                $('#totalRecords').text(d.total_records);
                $('#activeUsers').text(d.active_users);

                // 动态渲染餐别数量卡片（先移除上次加载的餐别卡片）
                $('#statGrid .stat-card[data-meal]').remove();
                if (d.meal_stats) {
                    d.meal_stats.forEach(function(meal) {
                        var color = meal.code === 'breakfast' ? '#f5a623' : (meal.code === 'lunch' ? '#4a90d9' : '#9b59b6');
                        $('#statGrid').append(
                            '<div class="stat-card" data-meal style="border-top: 3px solid ' + color + ';">' +
                                '<div class="number" style="color: ' + color + ';">' + meal.count + '</div>' +
                                '<div class="label">' + meal.name + '签到</div>' +
                            '</div>'
                        );
                    });
                }

                mealList = d.meal_stats || [];
            }
        });

        $.get(API.trend, params, function(res) {
            if (res.code === 0) {
                var cols = [[
                    { field: 'date', title: '日期', fixed: 'left' }
                ]];

                mealList.forEach(function(meal) {
                    cols[0].push({
                        field: meal.code + '_count',
                        title: meal.name,
                        width: 80
                    });
                });

                cols[0].push({ field: 'total_records', title: '签到次数', width: 100 });
                cols[0].push({ field: 'active_users', title: '签到人数', width: 100 });

                table.render({
                    elem: '#trendTable',
                    data: res.data,
                    cols: cols,
                    page: false,
                    maxHeight: 500,
                    parseData: function(res) {
                        return { "code": 0, "msg": "", "count": res.data.length, "data": res.data };
                    }
                });
            }
        });
    }

    loadStats();
    loadTodayStats();

    $('#searchBtn').on('click', loadStats);
});
</script>
</body>
</html>
