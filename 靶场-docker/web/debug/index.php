<?php
session_start();
require_once '../config.php';

// 信息泄露/Debug模块
$msg = '';

// 模拟 phpinfo
if (isset($_GET['phpinfo'])) {
    phpinfo();
    exit;
}

// 模拟敏感文件泄露
$mysql_config = [
    'host' => 'localhost',
    'user' => 'range_user',
    'password' => 'range_pass',
    'database' => 'range_db'
];

$server_info = [
    'PHP Version' => phpversion(),
    'Server IP' => $_SERVER['SERVER_ADDR'] ?? 'unknown',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'unknown',
    'Session Save Path' => session_save_path() ?: 'default',
    'Open Basedir' => ini_get('open_basedir') ?: 'unrestricted',
    'Disable Functions' => ini_get('disable_functions') ?: 'none'
];

if (isset($_GET['source'])) {
    $source_file = $_GET['source'];
    $allowed = ['config.php', 'index.php'];
    if (in_array(basename($source_file), $allowed)) {
        $msg = highlight_file($source_file, true);
    } elseif (basename($source_file) === 'debug.php') {
        $content = file_get_contents(__FILE__);
        $msg = highlight_string($content, true);
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head><meta charset="UTF-8"><title>🔧 信息泄露 - 靶场</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h1>🔧 信息泄露</h1>
    <div class="vuln-card">
        <h2>📖 漏洞说明</h2>
        <p>调试页面、phpinfo、源代码泄露等常见信息泄露问题。</p>
    </div>

    <!-- phpinfo -->
    <div class="section">
        <h2>📋 phpinfo (系统配置泄露)</h2>
        <p><a href="?phpinfo=1" target="_blank" style="color:#ffaa00;">查看 phpinfo →</a> (包含 PHP 配置、环境变量、路径信息)</p>
    </div>

    <!-- 服务器信息 -->
    <div class="section">
        <h2>🖥️ 服务器信息</h2>
        <table border="1" cellpadding="6" style="border-collapse:collapse;width:100%;">
            <?php foreach ($server_info as $key => $val): ?>
            <tr><td style="width:200px;background:#1e2a45;"><?= $key ?></td><td style="color:#00ff88;"><?= $val ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- 数据库配置 直接显示 -->
    <div class="section">
        <h2>🗄️ 数据库配置（硬编码泄露）</h2>
        <div class="code-block">
            <pre>Host:     <?= $mysql_config['host'] ?>
User:     <?= $mysql_config['user'] ?>
Password: <?= $mysql_config['password'] ?>
Database: <?= $mysql_config['database'] ?>
            </pre>
        </div>
    </div>

    <!-- 源代码查看 -->
    <div class="section">
        <h2>📝 源代码查看</h2>
        <form method="GET" style="margin:10px 0;">
            <select name="source">
                <option value="config.php">config.php（数据库配置）</option>
                <option value="index.php">index.php（首页源码）</option>
            </select>
            <button type="submit">查看源码</button>
        </form>
        <?php if ($msg): ?><div style="background:#0a0e17;padding:15px;border-radius:6px;overflow:auto;"><?= $msg ?></div><?php endif; ?>
        <div class="exploit-box">
            <h3>💥 利用思路</h3>
            <pre># 源码泄露可获取：
# 1. 数据库密码/API密钥
# 2. 业务逻辑漏洞
# 3. 硬编码凭证
# 4. 文件包含/SSRF利用链</pre>
        </div>
    </div>

    <p><a href="../">← 返回首页</a></p>
</div>
</body>
</html>
