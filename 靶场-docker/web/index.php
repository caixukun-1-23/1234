<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = rand(10000,99999);
    $_SESSION['username'] = 'user_'.$_SESSION['user_id'];
    $_SESSION['role'] = 'user';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🎯 Web缓存欺骗联动攻击靶场</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family:'Microsoft YaHei',sans-serif; background:#0a0e17; color:#e0e0e0; min-height:100vh; }
.header {
    background: linear-gradient(135deg, #0f1923 0%, #1a1a2e 100%);
    padding: 30px; border-bottom: 2px solid #00ff88; text-align:center;
}
.header h1 { font-size:2em; color:#00ff88; text-shadow:0 0 30px rgba(0,255,136,.3); margin-bottom:10px; }
.header p { color:#8899aa; font-size:14px; }
.container { max-width:1300px; margin:0 auto; padding:30px 20px; }

/* 架构图 */
.arch {
    background:#121826; border:1px solid #1e2a45; border-radius:12px;
    padding:25px; margin-bottom:30px;
}
.arch h2 { color:#00ff88; margin-bottom:15px; font-size:16px; }
.arch-box {
    display:flex; align-items:center; justify-content:center;
    flex-wrap:wrap; gap:12px; padding:15px; background:#0a0e17; border-radius:8px;
}
.arch-item {
    padding:12px 20px; border-radius:8px; font-size:13px; font-weight:bold; text-align:center; min-width:100px;
}
.arch-arrow { color:#445566; font-size:20px; font-weight:bold; }
.user-box { background:#4488ff; color:#fff; }
.nginx-box { background:#ffaa00; color:#111; }
.apache-box { background:#9944ff; color:#fff; }
.php-box { background:#ff4444; color:#fff; }

/* 攻击链 */
.chain { background:#121826; border:1px solid #1e2a45; border-radius:12px; padding:25px; margin-bottom:30px; }
.chain-steps { display:flex; flex-wrap:wrap; gap:10px; justify-content:center; }
.chain-step {
    background:#0a0e17; border:1px solid #1e2a45; border-radius:8px;
    padding:12px 18px; text-align:center; min-width:120px; flex:1;
}
.chain-step .num { display:inline-block; width:24px; height:24px; line-height:24px; border-radius:50%; background:#00ff88; color:#111; font-size:12px; font-weight:bold; margin-bottom:5px; }
.chain-step .label { font-size:12px; color:#8899aa; }
.chain-step .title { font-size:13px; font-weight:bold; margin:3px 0; }
.chain-arrow-row { text-align:center; color:#445566; font-size:18px; margin:5px 0; }

/* 攻击组合卡片 */
.section-title { display:flex; align-items:center; gap:10px; font-size:18px; color:#00ff88; margin:30px 0 20px; }
.section-title span { background:#1e2a45; padding:3px 10px; border-radius:12px; font-size:12px; }
.combo-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(360px,1fr)); gap:16px; margin-bottom:30px; }
.combo-card {
    background:#121826; border:1px solid #1e2a45; border-radius:12px;
    padding:20px; transition:all .3s; cursor:pointer;
}
.combo-card:hover { transform:translateY(-3px); border-color:#00ff88; box-shadow:0 8px 25px rgba(0,255,136,.1); }
.combo-card h3 { color:#00ff88; font-size:15px; margin-bottom:8px; }
.combo-card .badge {
    display:inline-block; padding:2px 8px; border-radius:4px;
    font-size:11px; margin:2px; font-weight:bold;
}
.badge-red { background:#ff4444; }
.badge-blue { background:#4488ff; }
.badge-yellow { background:#ffaa00; color:#111; }
.badge-purple { background:#9944ff; }
.badge-green { background:#00cc66; color:#111; }
.badge-cyan { background:#00cccc; color:#111; }
.combo-card p { font-size:13px; color:#8899aa; margin:8px 0; line-height:1.6; }
.combo-card .steps { background:#0a0e17; padding:10px; border-radius:6px; font-size:12px; color:#aabbcc; margin-top:8px; }
.combo-card .steps code { color:#00ff88; }
.combo-card .go-btn {
    display:inline-block; margin-top:10px; padding:6px 14px;
    background:#00ff88; color:#111; border-radius:5px;
    text-decoration:none; font-size:12px; font-weight:bold;
}

/* 单漏洞模块 */
.single-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:12px; margin-bottom:30px; }
.single-card {
    background:#121826; border:1px solid #1e2a45; border-radius:8px;
    padding:15px; text-align:center; transition:all .3s;
}
.single-card:hover { border-color:#4488ff; transform:translateY(-2px); }
.single-card .emoji { font-size:28px; margin-bottom:5px; }
.single-card .name { font-size:13px; font-weight:bold; }
.single-card a { color:#e0e0e0; text-decoration:none; }
.single-card:hover a { color:#4488ff; }

.info-bar {
    background:#1a1a2e; border-radius:8px; padding:12px 18px;
    display:flex; align-items:center; gap:12px; margin-bottom:25px; font-size:13px;
    border-left:4px solid #ffaa00;
}
.info-bar .key { background:#1e2a45; padding:2px 8px; border-radius:4px; font-family:monospace; }
</style>
</head>
<body>

<div class="header">
    <h1>🎯 缓存欺骗联动攻击靶场</h1>
    <p>用户 → <strong>Nginx(缓存层)</strong> → Apache(PHP后端) | 端口: <code>80</code> (Nginx) / <code>8080</code> (直接Apache)</p>
</div>

<div class="container">

    <!-- 架构图 -->
    <div class="arch">
        <h2>🏗️ 靶场架构</h2>
        <div class="arch-box">
            <div class="arch-item user-box">👤 用户/攻击者</div>
            <div class="arch-arrow">→</div>
            <div class="arch-item nginx-box">🔄 Nginx (缓存层)<br><small style="font-weight:normal;">:80 | 缓存动态页面</small></div>
            <div class="arch-arrow">→</div>
            <div class="arch-item apache-box">🐘 Apache<br><small style="font-weight:normal;">:8080 | PHP后端</small></div>
            <div class="arch-arrow">→</div>
            <div class="arch-item php-box">⚡ PHP/MySQL</div>
        </div>
        <p style="margin-top:12px;font-size:12px;color:#667788;">💡 Nginx 缓存键: <code>$scheme$request_method$host$uri</code> | ⚠️ 未包含请求头 → 缓存投毒可影响所有用户</p>
    </div>

    <!-- 攻击链说明 -->
    <div class="chain">
        <h2 style="color:#00ff88;margin-bottom:15px;font-size:16px;">🔗 缓存欺骗攻击链</h2>
        <div class="chain-steps">
            <div class="chain-step"><div class="num">1</div><div class="label">探测</div><div class="title">发现缓存</div><div style="font-size:11px;color:#667788;">X-Cache-Status: HIT</div></div>
            <div class="chain-step"><div class="num">2</div><div class="label">投毒</div><div class="title">构造恶意请求</div><div style="font-size:11px;color:#667788;">X-Forwarded-Host投毒</div></div>
            <div class="chain-step"><div class="num">3</div><div class="label">缓存</div><div class="title">Nginx缓存被污染</div><div style="font-size:11px;color:#667788;">缓存键不包含Header</div></div>
            <div class="chain-step"><div class="num">4</div><div class="label">影响</div><div class="title">所有用户受影响</div><div style="font-size:11px;color:#667788;">恶意内容命中缓存</div></div>
        </div>
    </div>

    <!-- 状态信息 -->
    <div class="info-bar">
        <span>👤 当前用户:</span>
        <span class="key"><?= htmlspecialchars($_SESSION['username']) ?></span>
        <span>角色:</span>
        <span class="key"><?= $_SESSION['role'] ?></span>
        <span>直接访问Apache(绕过缓存):</span>
        <span class="key"><a href="http://localhost:8080/" style="color:#ffaa00;">localhost:8080</a></span>
    </div>

    <!-- ====== 联动攻击组合 ====== -->
    <div class="section-title">
        🎬 联动攻击组合 <span>Combined Attacks</span>
    </div>

    <div class="combo-grid">
        <!-- 组合1: 缓存 + XSS -->
        <div class="combo-card">
            <h3>🔀 + 📜 缓存投毒 → XSS会话劫持</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-yellow">XSS</span>
            <span class="badge badge-blue">CSRF</span>
            <p>通过X-Forwarded-Host在缓存页面注入恶意JS，所有缓存用户自动执行XSS，窃取Cookie完成会话劫持</p>
            <div class="steps">
                ① <code>curl -H "X-Forwarded-Host: evil.com/xss.js" http://localhost/</code><br>
                ② Nginx缓存被污染 → 所有用户加载evil.com的恶意脚本<br>
                ③ Cookie被发送到攻击者服务器 → Session接管
            </div>
            <a href="combo_cache_xss.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合2: 缓存 + CSRF -->
        <div class="combo-card">
            <h3>🔀 + 🔗 缓存钓鱼 → CSRF密码修改</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-blue">CSRF</span>
            <p>缓存投毒将页面中的表单提交地址改为攻击者服务器，用户提交表单时密码被发送到攻击者</p>
            <div class="steps">
                ① 缓存投毒修改页面中的 form action<br>
                ② 用户看到的是正常页面的缓存版本<br>
                ③ 用户输入密码 → 数据送到攻击者手中
            </div>
            <a href="combo_cache_csrf.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合3: 缓存 + 文件上传 -->
        <div class="combo-card">
            <h3>🔀 + 📤 缓存投毒 → 持久化后门</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-yellow">文件上传</span>
            <p>上传图片马后，通过缓存欺骗让Nginx把恶意文件当成JS缓存，所有用户加载时执行后门</p>
            <div class="steps">
                ① 上传WebShell到 <code>/fileupload/uploads/</code><br>
                ② 通过路径欺骗 <code>/uploads/shell.js</code> 让Nginx缓存<br>
                ③ 其他用户访问时拿到缓存的恶意JS
            </div>
            <a href="combo_cache_upload.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合4: 缓存 + SSRF 内网扫描 -->
        <div class="combo-card">
            <h3>🔀 + 🌐 缓存投毒 → SSRF内网探测</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-purple">SSRF</span>
            <p>让缓存服务器代替攻击者扫描内网，通过缓存键操纵将内网响应缓存到外部可访问的路径</p>
            <div class="steps">
                ① SSRF扫描出内网服务信息<br>
                ② 操纵缓存使内网响应被外部缓存<br>
                ③ 外部用户通过缓存读取内网数据
            </div>
            <a href="combo_cache_ssrf.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合5: 缓存 + LFI 源码泄露 -->
        <div class="combo-card">
            <h3>🔀 + 📁 缓存投毒 → LFI源码读取</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-red">LFI</span>
            <p>利用缓存服务器缓存了包含敏感文件的响应，让后续用户能直接获取配置文件内容</p>
            <div class="steps">
                ① LFI读取 <code>php://filter/.../config.php</code><br>
                ② 缓存服务器缓存了这个响应<br>
                ③ 其他用户访问正常URL时也能拿到config
            </div>
            <a href="combo_cache_lfi.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合6: 缓存 + SQL注入 -->
        <div class="combo-card">
            <h3>🔀 + 💉 缓存投毒 → SQL数据窃取</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-red">SQL注入</span>
            <p>将SQL注入后的敏感数据通过缓存暴露出去，不需要每次都注入查询</p>
            <div class="steps">
                ① SQL注入获取用户表数据<br>
                ② 让结果页面被Nginx缓存<br>
                ③ 后续访问直接拿缓存的全部数据
            </div>
            <a href="combo_cache_sqli.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合7: 缓存 + 反序列化 -->
        <div class="combo-card">
            <h3>🔀 + 🧩 缓存投毒 → 反序列化RCE</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-purple">反序列化</span>
            <p>缓存包含反序列化payload的响应，让其他触发缓存的用户自动执行反序列化攻击</p>
            <div class="steps">
                ① 构造反序列化payload链<br>
                ② 使包含payload的响应被Nginx缓存<br>
                ③ 任意用户访问缓存 → RCE
            </div>
            <a href="combo_cache_deserialize.php" class="go-btn">🚀 执行此攻击</a>
        </div>

        <!-- 组合8: 缓存 + Debug信息泄露 -->
        <div class="combo-card">
            <h3>🔀 + 🔧 缓存投毒 → 敏感信息泄露</h3>
            <span class="badge badge-cyan">缓存欺骗</span>
            <span class="badge badge-green">信息泄露</span>
            <p>将phpinfo等调试信息通过缓存暴露给所有访问者</p>
            <div class="steps">
                ① 访问 <code>/debug/?phpinfo=1</code><br>
                ② Nginx缓存的phpinfo响应被HIT<br>
                ③ 其他用户看到phpinfo中的敏感配置
            </div>
            <a href="combo_cache_debug.php" class="go-btn">🚀 执行此攻击</a>
        </div>
    </div>

    <!-- ====== 独立漏洞模块 ====== -->
    <div class="section-title">
        🧪 独立漏洞模块 <span>Single Vulnerabilities</span>
    </div>

    <div class="single-grid">
        <div class="single-card"><a href="webcache/"><div class="emoji">🔀</div><div class="name">Web缓存欺骗</div><div style="font-size:11px;color:#667788;">x3 投毒场景</div></a></div>
        <div class="single-card"><a href="sqli/"><div class="emoji">💉</div><div class="name">SQL注入</div><div style="font-size:11px;color:#667788;">4种注入手法</div></a></div>
        <div class="single-card"><a href="xss/"><div class="emoji">📜</div><div class="name">XSS</div><div style="font-size:11px;color:#667788;">3种类型</div></a></div>
        <div class="single-card"><a href="csrf/"><div class="emoji">🔗</div><div class="name">CSRF</div><div style="font-size:11px;color:#667788;">无Token验证</div></a></div>
        <div class="single-card"><a href="ssrf/"><div class="emoji">🌐</div><div class="name">SSRF</div><div style="font-size:11px;color:#667788;">内网探测</div></a></div>
        <div class="single-card"><a href="lfi/"><div class="emoji">📁</div><div class="name">LFI/RFI</div><div style="font-size:11px;color:#667788;">路径遍历+伪协议</div></a></div>
        <div class="single-card"><a href="fileupload/"><div class="emoji">📤</div><div class="name">文件上传</div><div style="font-size:11px;color:#667788;">3种绕过手法</div></a></div>
        <div class="single-card"><a href="deserialize/"><div class="emoji">🧩</div><div class="name">反序列化</div><div style="font-size:11px;color:#667788;">3个漏洞类</div></a></div>
        <div class="single-card"><a href="admin/"><div class="emoji">🔐</div><div class="name">后台管理</div><div style="font-size:11px;color:#667788;">Admin Flag</div></a></div>
        <div class="single-card"><a href="debug/"><div class="emoji">🔧</div><div class="name">信息泄露</div><div style="font-size:11px;color:#667788;">phpinfo</div></a></div>
    </div>

</div>
</body>
</html>
