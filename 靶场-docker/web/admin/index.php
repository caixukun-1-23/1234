<?php
session_start();
require_once '../config.php';

// 后台管理模块 — 需要 admin 角色才能访问
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head><meta charset="UTF-8"><title>🔐 后台管理 - 靶场</title>
    <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
    <div class="container">
        <h1>🔐 后台管理</h1>
        <div class="vuln-card" style="text-align:center;padding:40px;">
            <div style="font-size:60px;margin-bottom:20px;">🔒</div>
            <h2 style="color:#ff6644;">访问被拒绝</h2>
            <p>需要 <strong>admin</strong> 角色才能访问此页面。</p>
            <p>当前角色：<code style="color:#ffaa00;"><?= $_SESSION['role'] ?></code></p>
            <div class="exploit-box" style="text-align:left;margin-top:20px;">
                <h3>💡 如何获取admin权限？</h3>
                <ul>
                    <li>SQL注入直接修改角色</li>
                    <li>CSRF利用管理员的Cookie修改角色</li>
                    <li>缓存投毒伪造管理会话</li>
                    <li>反序列化RCE写入Session</li>
                </ul>
            </div>
        </div>
        <p><a href="../">← 返回首页</a></p>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// ---- 以下是 admin 可见内容 ----
$flag = 'flag{cach3_p01s0n_m4st3r_2024}';

// 获取所有用户
$users = $conn->query("SELECT id, username, role, email FROM users");
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head><meta charset="UTF-8"><title>🔐 后台管理 - 靶场</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h1>🔐 后台管理</h1>
    <div style="background:#0a0e17;border:2px solid #00ff88;border-radius:12px;padding:25px;margin:20px 0;text-align:center;">
        <h2 style="color:#00ff88;font-size:24px;">🎉 FLAG</h2>
        <code style="font-size:20px;background:#1e2a45;padding:10px 20px;border-radius:8px;display:inline-block;margin:10px 0;"><?= $flag ?></code>
    </div>

    <div class="section">
        <h2>👥 用户管理</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse;width:100%;">
            <tr style="background:#1e2a45;">
                <th>ID</th><th>用户名</th><th>角色</th><th>邮箱</th>
            </tr>
            <?php while($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td style="color:<?= $u['role']==='admin'?'#00ff88':'#8899aa' ?>;"><?= $u['role'] ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <p><a href="../">← 返回首页</a></p>
</div>
</body>
</html>
