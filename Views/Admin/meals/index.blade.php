<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>餐别设置 - 订餐签到</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        .meal-card { border: 1px solid #e8e8e8; border-radius: 8px; padding: 20px; margin-bottom: 15px; }
        .meal-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .meal-time-input { display: flex; align-items: center; gap: 10px; }
        .color-picker { width: 40px; height: 32px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<div class="pear-container">
    <div class="layui-card">
        <div class="layui-card-body">
            <div style="margin-bottom: 15px;">
                <button type="button" class="layui-btn layui-btn-normal" id="addMealBtn">
                    <i class="fa fa-plus"></i> 新增餐别
                </button>
            </div>

            <div id="mealList"></div>
        </div>
    </div>
</div>

@verbatim
<script type="text/html" id="mealCardTpl">
    <div class="meal-card" data-id="{{d.id}}">
        <div class="meal-card-header">
            <div>
                <i class="{{d.icon}}" style="color: {{d.color}}; font-size: 20px; margin-right: 10px;"></i>
                <strong style="font-size: 16px;">{{d.name}}</strong>
                <span class="layui-badge {{d.status === 1 ? 'layui-bg-green' : 'layui-bg-gray'}}" style="margin-left: 10px;">
                    {{d.status === 1 ? '启用' : '禁用'}}
                </span>
            </div>
            <div>
                <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
                <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="delete">删除</a>
            </div>
        </div>
        <div>
            <label>签到时间：</label>
            <strong>{{d.start_time}}</strong> 至 <strong>{{d.end_time}}</strong>
        </div>
    </div>
</script>
@endverbatim

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['form', 'layer', 'jquery', 'iconSelectedPlus'], function () {
    var form = layui.form, layer = layui.layer, $ = layui.jquery;
    var iconSelectedPlus = layui.iconSelectedPlus;
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

    var API = {
        list: '/admin/cmspro/ordersign/meals/api/list',
        store: '/admin/cmspro/ordersign/meals/api/store',
        update: function(id) { return '/admin/cmspro/ordersign/meals/api/' + id + '/update'; },
        deleteItem: function(id) { return '/admin/cmspro/ordersign/meals/api/' + id + '/delete'; }
    };

    function loadMeals() {
        $.get(API.list, function(res) {
            if (res.code === 0) {
                var html = '';
                res.data.forEach(function(item) {
                    html += '<div class="meal-card" data-id="' + item.id + '">' +
                        '<div class="meal-card-header">' +
                            '<div>' +
                                '<i class="' + (item.icon || 'fa fa-cutlery') + '" style="color: ' + (item.color || '#4a90d9') + '; font-size: 20px; margin-right: 10px;"></i>' +
                                '<strong style="font-size: 16px;">' + item.name + '</strong>' +
                                '<span class="layui-badge ' + (item.status === 1 ? 'layui-bg-green' : 'layui-bg-gray') + '" style="margin-left: 10px;">' + (item.status === 1 ? '启用' : '禁用') + '</span>' +
                            '</div>' +
                            '<div>' +
                                '<a class="layui-btn layui-btn-xs" data-action="edit" data-id="' + item.id + '">编辑</a> ' +
                                '<a class="layui-btn layui-btn-danger layui-btn-xs" data-action="delete" data-id="' + item.id + '">删除</a>' +
                            '</div>' +
                        '</div>' +
                        '<div style="padding-left: 30px;">签到时间：<strong>' + item.start_time + '</strong> 至 <strong>' + item.end_time + '</strong></div>' +
                    '</div>';
                });
                $('#mealList').html(html);
            }
        });
    }

    loadMeals();

    function openMealForm(data) {
        var isEdit = !!data;
        var title = isEdit ? '编辑餐别' : '新增餐别';

        layer.open({
            type: 1,
            title: title,
            area: ['500px', '480px'],
            content: '<div style="padding: 20px;">' +
                '<form class="layui-form" id="mealForm">' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">编码</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="text" name="code" required placeholder="breakfast/lunch/dinner" value="' + (data ? data.code : '') + '" class="layui-input" ' + (isEdit ? 'readonly' : '') + '>' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">名称</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="text" name="name" required value="' + (data ? data.name : '') + '" class="layui-input">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">开始时间</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="time" name="start_time" required value="' + (data ? data.start_time : '') + '" class="layui-input">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">结束时间</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="time" name="end_time" required value="' + (data ? data.end_time : '') + '" class="layui-input">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">图标</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="text" name="icon" placeholder="选择图标" value="' + (data ? (data.icon || '') : '') + '" class="layui-input icon-selected1">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">颜色</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="color" name="color" value="' + (data ? (data.color || '#4a90d9') : '#4a90d9') + '" class="color-picker">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">排序</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="number" name="sort" value="' + (data ? data.sort : 0) + '" class="layui-input">' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item">' +
                        '<label class="layui-form-label">状态</label>' +
                        '<div class="layui-input-block">' +
                            '<input type="checkbox" name="status" lay-skin="switch" lay-text="启用|禁用" ' + (!data || data.status == 1 ? 'checked' : '') + '>' +
                        '</div>' +
                    '</div>' +
                    '<div class="layui-form-item" style="text-align: center;">' +
                        '<button type="button" class="layui-btn" id="saveMealBtn">保存</button>' +
                    '</div>' +
                '</form>' +
            '</div>'
        });

        form.render();

        // 初始化图标选择器
        iconSelectedPlus.render('.icon-selected1');

        $('#saveMealBtn').on('click', function() {
            var params = {};
            $('#mealForm').serializeArray().forEach(function(item) {
                params[item.name] = item.value;
            });

            // 处理状态开关
            params.status = $('#mealForm input[name="status"]').prop('checked') ? 1 : 0;

            // 获取图标选择器的值
            var iconVal = $('#mealForm').find('.icon-selected-plus-input').val();
            if (iconVal) {
                params.icon = iconVal;
            }

            if (!params.code || !params.name || !params.start_time || !params.end_time) {
                layer.msg('请填写完整信息', { icon: 2 });
                return;
            }

            var url = isEdit ? API.update(data.id) : API.store;
            var type = isEdit ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: params,
                success: function(res) {
                    if (res.code === 0) {
                        layer.msg('保存成功', { icon: 1 });
                        layer.closeAll();
                        loadMeals();
                    } else {
                        layer.msg(res.message || '保存失败', { icon: 2 });
                    }
                }
            });
        });
    }

    $('#addMealBtn').on('click', function() {
        openMealForm(null);
    });

    $(document).on('click', '[data-action="edit"]', function() {
        var id = $(this).data('id');
        $.get(API.list, function(res) {
            if (res.code === 0) {
                var item = res.data.find(function(m) { return m.id === id; });
                if (item) openMealForm(item);
            }
        });
    });

    $(document).on('click', '[data-action="delete"]', function() {
        var id = $(this).data('id');
        layer.confirm('确定要删除这个餐别吗？', function(index) {
            $.ajax({
                url: API.deleteItem(id),
                type: 'DELETE',
                success: function(res) {
                    if (res.code === 0) {
                        layer.msg('删除成功', { icon: 1 });
                        loadMeals();
                    } else {
                        layer.msg(res.message || '删除失败', { icon: 2 });
                    }
                }
            });
            layer.close(index);
        });
    });
});
</script>
</body>
</html>
