-- 初始化靶场数据库
CREATE DATABASE IF NOT EXISTS range_db;
USE range_db;

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 插入测试用户
INSERT INTO users (username, password, role, email) VALUES
    ('admin', 'admin123', 'admin', 'admin@range.local'),
    ('test', 'test123', 'user', 'test@range.local'),
    ('alice', 'alice_pass', 'user', 'alice@range.local'),
    ('bob', 'b0b_p@ss', 'user', 'bob@range.local');

-- Flag 表（CTF 风格的 flag）
CREATE TABLE IF NOT EXISTS flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag_name VARCHAR(100) NOT NULL,
    flag_value VARCHAR(255) NOT NULL,
    description TEXT
);

INSERT INTO flags (flag_name, flag_value, description) VALUES
    ('FLAG_ADMIN', 'flag{cach3_p01s0n_m4st3r_2024}', '后台管理页面Flag'),
    ('FLAG_SQLI', 'flag{un10n_b4s3d_sql_1nj3ct10n}', 'SQL注入模块Flag'),
    ('FLAG_XSS', 'flag{xss_w1th_cach3_p01s0n}', 'XSS缓存投毒Flag'),
    ('FLAG_LFI', 'flag{l0c4l_f1le_1nclus10n}', 'LFI模块Flag'),
    ('FLAG_DESERIALIZE', 'flag{ph4r_d3s3r14l1z3_rce}', '反序列化RCE Flag');

-- 日志表（用于缓存攻击痕迹）
CREATE TABLE IF NOT EXISTS attack_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attacker_ip VARCHAR(45),
    attack_type VARCHAR(50),
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 文章/内容表（用于缓存 + CSRF 攻击场景）
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    content TEXT,
    author_id INT,
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (title, content, author_id) VALUES
    ('欢迎使用缓存欺骗靶场', '这是一个用于学习Web缓存欺骗及其组合攻击的靶场平台。', 1),
    ('缓存投毒原理', '通过操纵未纳入缓存键的头部（如X-Forwarded-Host），攻击者可以在缓存服务器中注入恶意内容。', 1);
