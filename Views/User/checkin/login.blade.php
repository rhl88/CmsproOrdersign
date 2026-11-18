<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>订餐签到 - 登录</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            background: #fff;
            border-radius: 16px;
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header .icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 10px;
        }
        .login-header h1 {
            font-size: 22px;
            color: #333;
            margin-bottom: 5px;
        }
        .login-header p {
            color: #999;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            -webkit-appearance: none;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary:active {
            transform: scale(0.98);
        }
        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .btn-secondary {
            width: 100%;
            padding: 12px;
            background: #f5f5f5;
            color: #666;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
        }
        .message {
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            display: none;
        }
        .message.error {
            background: #fff2f0;
            border: 1px solid #ffccc7;
            color: #cf1322;
            display: block;
        }
        .message.success {
            background: #f6ffed;
            border: 1px solid #b7eb8f;
            color: #52c41a;
            display: block;
        }
        .tabs {
            display: flex;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        .tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            color: #999;
            font-size: 15px;
            transition: all 0.3s;
        }
        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
            font-weight: 600;
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        @media (max-width: 480px) {
            .login-container { padding: 30px 20px; border-radius: 12px; }
            .login-header h1 { font-size: 20px; }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-header">
        <div class="icon"><i class="fa fa-cutlery"></i></div>
        <h1>订餐签到</h1>
        <p>快速、便捷的餐别签到</p>
    </div>

    <div id="message" class="message"></div>

    <div class="tabs">
        <div class="tab active" data-tab="login">登录</div>
        <div class="tab" data-tab="register">注册</div>
    </div>

    <div class="tab-content active" id="loginTab">
        <form id="loginForm">
            <div class="form-group">
                <label>姓名</label>
                <input type="text" name="name" id="loginName" placeholder="请输入姓名" required autocomplete="username">
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" id="loginPassword" placeholder="请输入密码" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn-primary" id="loginBtn">登 录</button>
        </form>
    </div>

    <div class="tab-content" id="registerTab">
        <form id="registerForm">
            <div class="form-group">
                <label>姓名</label>
                <input type="text" name="name" id="registerName" placeholder="请输入姓名" required>
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" id="registerPassword" placeholder="至少6位密码" required minlength="6">
            </div>
            <div class="form-group">
                <label>确认密码</label>
                <input type="password" id="confirmPassword" placeholder="再次输入密码" required minlength="6">
            </div>
            <div class="form-group">
                <label>手机号（选填）</label>
                <input type="tel" name="phone" id="registerPhone" placeholder="请输入手机号" maxlength="11">
            </div>
            <div class="form-group">
                <label>部门/科室（选填）</label>
                <input type="text" name="department" id="registerDepartment" placeholder="请输入部门/科室">
            </div>
            <button type="submit" class="btn-primary" id="registerBtn">注 册</button>
        </form>
    </div>
</div>

<script>
var CSRF_TOKEN = '{{ csrf_token() }}';
var APP_BASE = '{{ $appBase ?? '' }}';

function appUrl(path) {
    return APP_BASE + path;
}

function showMessage(text, type) {
    var msg = document.getElementById('message');
    msg.textContent = text;
    msg.className = 'message ' + type;
}

function hideMessage() {
    document.getElementById('message').className = 'message';
    document.getElementById('message').textContent = '';
}

document.querySelectorAll('.tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        hideMessage();
        document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
        document.querySelectorAll('.tab-content').forEach(function(c) { c.classList.remove('active'); });
        tab.classList.add('active');
        var tabId = tab.dataset.tab + 'Tab';
        document.getElementById(tabId).classList.add('active');
    });
});

document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    hideMessage();

    var btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.textContent = '登录中...';

    var data = {
        name: document.getElementById('loginName').value.trim(),
        password: document.getElementById('loginPassword').value
    };

    fetch(appUrl('/checkin/api/login'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify(data),
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            showMessage('登录成功，正在跳转...', 'success');
            setTimeout(function() {
                window.location.href = appUrl('/checkin');
            }, 500);
        } else {
            showMessage(res.message || '登录失败', 'error');
            btn.disabled = false;
            btn.textContent = '登 录';
        }
    })
    .catch(function(err) {
        showMessage('网络错误，请重试', 'error');
        btn.disabled = false;
        btn.textContent = '登 录';
    });
});

document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    hideMessage();

    var password = document.getElementById('registerPassword').value;
    var confirmPwd = document.getElementById('confirmPassword').value;

    if (password !== confirmPwd) {
        showMessage('两次输入的密码不一致', 'error');
        return;
    }

    var btn = document.getElementById('registerBtn');
    btn.disabled = true;
    btn.textContent = '注册中...';

    var data = {
        name: document.getElementById('registerName').value.trim(),
        password: password,
        phone: document.getElementById('registerPhone').value.trim(),
        department: document.getElementById('registerDepartment').value.trim()
    };

    fetch(appUrl('/checkin/api/register'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify(data),
        credentials: 'same-origin'
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        if (res.code === 0) {
            showMessage('注册成功，请登录', 'success');
            setTimeout(function() {
                document.querySelector('.tab[data-tab="login"]').click();
                document.getElementById('loginName').value = data.name;
            }, 1000);
        } else {
            showMessage(res.message || '注册失败', 'error');
            btn.disabled = false;
            btn.textContent = '注 册';
        }
    })
    .catch(function(err) {
        showMessage('网络错误，请重试', 'error');
        btn.disabled = false;
        btn.textContent = '注 册';
    });
});
</script>
</body>
</html>
