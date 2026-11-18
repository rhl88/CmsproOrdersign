<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>签到记录 - 订餐签到</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        .layui-form-item .layui-input-inline{width: 100px;}
        .meal-tag { padding: 2px 8px; border-radius: 4px; font-size: 12px; color: #fff; }
        .meal-breakfast { background: #f5a623; }
        .meal-lunch { background: #4a90d9; }
        .meal-dinner { background: #9b59b6; }
        .late-tag { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
<div class="pear-container">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form" id="searchForm">
                <div class="layui-form-item" style="margin-bottom: 10px;">
                    <div class="layui-inline">
                        <label class="layui-form-label">用户</label>
                        <div class="layui-input-inline">
                            <input type="text" name="user_name" id="userName" placeholder="请输入姓名" autocomplete="off" class="layui-input" style="width: 160px;">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">餐别</label>
                        <div class="layui-input-inline">
                            <select name="meal_type" lay-filter="mealType">
                                <option value="">全部</option>
                                <option value="breakfast">早餐</option>
                                <option value="lunch">午餐</option>
                                <option value="dinner">晚餐</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">状态</label>
                        <div class="layui-input-inline">
                            <select name="status" lay-filter="statusFilter">
                                <option value="">全部</option>
                                <option value="1">已确认</option>
                                <option value="0">已取消</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">日期</label>
                        <div class="layui-input-inline">
                            <input type="text" name="start_date" id="startDate" placeholder="开始日期" class="layui-input" style="width: 130px;">
                        </div>
                        <div class="layui-form-mid">至</div>
                        <div class="layui-input-inline">
                            <input type="text" name="end_date" id="endDate" placeholder="结束日期" class="layui-input" style="width: 130px;">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn layui-btn-normal" id="searchBtn">
                            <i class="fa fa-search"></i> 搜索
                        </button>
                        <button type="button" class="layui-btn" id="resetBtn">
                            <i class="fa fa-refresh"></i> 重置
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="layui-card">
        <div class="layui-card-body">
            <div style="margin-bottom: 10px;">
                <button type="button" class="layui-btn layui-btn-danger" id="batchDeleteBtn">
                    <i class="fa fa-trash"></i> 批量删除
                </button>
            </div>

            <table id="table" lay-filter="table"></table>
        </div>
    </div>
</div>

@verbatim
<script type="text/html" id="mealTpl">
    {{# if(d.meal_type === 'breakfast'){ }}
    <span class="meal-tag meal-breakfast">早餐</span>
    {{# } else if(d.meal_type === 'lunch'){ }}
    <span class="meal-tag meal-lunch">午餐</span>
    {{# } else if(d.meal_type === 'dinner'){ }}
    <span class="meal-tag meal-dinner">晚餐</span>
    {{# } }}
</script>

<script type="text/html" id="statusTpl">
    {{# if(d.status === 1){ }}
    <span class="layui-badge layui-bg-green">已确认</span>
    {{# } else { }}
    <span class="layui-badge layui-bg-gray">已取消</span>
    {{# } }}
</script>

<script type="text/html" id="lateTpl">
    {{# if(d.is_late === 1){ }}
    <span class="late-tag"><i class="fa fa-exclamation-triangle"></i> 超时</span>
    {{# } else { }}
    <span style="color: #52c41a;">正常</span>
    {{# } }}
</script>

<script type="text/html" id="操作Tpl">
    <a class="layui-btn layui-btn-xs" lay-event="view">详情</a>
    {{# if(d.status === 1){ }}
    <a class="layui-btn layui-btn-warm layui-btn-xs" lay-event="cancel">取消</a>
    {{# } }}
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="delete">删除</a>
</script>
@endverbatim

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery', 'laydate'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery, laydate = layui.laydate;

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

    var API = {
        list: '/admin/cmspro/ordersign/records/api/list',
        deleteItem: function(id) { return '/admin/cmspro/ordersign/records/api/' + id + '/delete'; },
        batchDelete: '/admin/cmspro/ordersign/records/api/batch-delete',
        cancel: function(id) { return '/admin/cmspro/ordersign/records/api/' + id + '/cancel'; },
        detail: function(id) { return '/admin/cmspro/ordersign/records/api/' + id; }
    };

    laydate.render({ elem: '#startDate', type: 'date' });
    laydate.render({ elem: '#endDate', type: 'date' });

    var tableIns = table.render({
        elem: '#table',
        url: API.list,
        cellMinWidth: 120,
        page: true,
        limits: [10, 20, 50, 100],
        limit: 20,
        cols: [[
            { type: 'checkbox', fixed: 'left' },
            { field: 'id', title: 'ID'},
            { field: 'user_name', title: '姓名' },
            { field: 'meal_type', title: '餐别', templet: '#mealTpl' },
            { field: 'sign_date', title: '签到日期' },
            { field: 'sign_time', title: '签到时间' },
            { field: 'is_late', title: '状态', templet: '#lateTpl' },
            { field: 'status', title: '确认状态', templet: '#statusTpl' },
            { field: 'remark', title: '备注' },
            { title: '操作', toolbar: '#操作Tpl', width: 180, fixed: 'right' }
        ]],
        parseData: function(res) {
            return {
                "code": res.code,
                "msg": res.message,
                "count": res.data.pagination.total,
                "data": res.data.items
            };
        }
    });

    $('#searchBtn').on('click', function() {
        var params = {};
        $('#searchForm').serializeArray().forEach(function(item) {
            if (item.value) params[item.name] = item.value;
        });
        tableIns.reload({ where: params, page: { curr: 1 } });
    });

    $('#resetBtn').on('click', function() {
        $('#searchForm')[0].reset();
        form.render();
        tableIns.reload({ where: {}, page: { curr: 1 } });
    });

    $('#batchDeleteBtn').on('click', function() {
        var checkStatus = table.checkStatus('table');
        var ids = checkStatus.data.map(function(item) { return item.id; });
        if (ids.length === 0) {
            layer.msg('请先选择要删除的记录', { icon: 0 });
            return;
        }
        layer.confirm('确定要删除选中的 ' + ids.length + ' 条记录吗？', function(index) {
            $.ajax({
                url: API.batchDelete,
                type: 'POST',
                data: { ids: ids },
                success: function(res) {
                    if (res.code === 0) {
                        layer.msg('删除成功', { icon: 1 });
                        tableIns.reload();
                    } else {
                        layer.msg(res.message || '删除失败', { icon: 2 });
                    }
                }
            });
            layer.close(index);
        });
    });

    table.on('tool(table)', function(obj) {
        var data = obj.data;
        if (obj.event === 'view') {
            $.get(API.detail(data.id), function(res) {
                if (res.code === 0) {
                    var d = res.data;
                    layer.open({
                        type: 1,
                        title: '签到详情',
                        area: ['400px', '350px'],
                        content: '<div style="padding: 20px;">' +
                            '<p><strong>姓名：</strong>' + d.user_name + '</p>' +
                            '<p><strong>餐别：</strong>' + d.meal_name + '</p>' +
                            '<p><strong>签到日期：</strong>' + d.sign_date + '</p>' +
                            '<p><strong>签到时间：</strong>' + d.sign_time + '</p>' +
                            '<p><strong>是否超时：</strong>' + (d.is_late ? '是' : '否') + '</p>' +
                            '<p><strong>状态：</strong>' + (d.status ? '已确认' : '已取消') + '</p>' +
                            (d.remark ? '<p><strong>备注：</strong>' + d.remark + '</p>' : '') +
                            '</div>'
                    });
                }
            });
        } else if (obj.event === 'cancel') {
            layer.confirm('确定要取消这条签到记录吗？', function(index) {
                $.post(API.cancel(data.id), function(res) {
                    if (res.code === 0) {
                        layer.msg('已取消', { icon: 1 });
                        tableIns.reload();
                    } else {
                        layer.msg(res.message || '操作失败', { icon: 2 });
                    }
                });
                layer.close(index);
            });
        } else if (obj.event === 'delete') {
            layer.confirm('确定要删除这条记录吗？', function(index) {
                $.post(API.deleteItem(data.id), function(res) {
                    if (res.code === 0) {
                        layer.msg('删除成功', { icon: 1 });
                        tableIns.reload();
                    } else {
                        layer.msg(res.message || '删除失败', { icon: 2 });
                    }
                });
                layer.close(index);
            });
        }
    });
});
</script>
</body>
</html>
