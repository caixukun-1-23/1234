# 🎯 Web缓存欺骗联动攻击靶场

一个基于 Docker 的 Web 安全靶场，专注于 **Web缓存欺骗（Web Cache Poisoning）** 及其与多种漏洞的组合攻击。

## 📐 架构

```
用户/攻击者 → Nginx(:80 缓存层) → Apache(:8080 PHP后端) → MariaDB
```

| 服务 | 端口 | 说明 |
|------|------|------|
| Nginx | `:80` | 缓存层，刻意配置了多个缓存漏洞 |
| Apache | `:8080` | PHP 后端（可直接绕过缓存访问，无法直接外部访问） |
| MariaDB | `:3306` | 数据库 |

## 🚀 启动

```bash
cd 靶场-docker
docker compose up -d
```

访问 http://localhost 即可开始练习。

## 🎯 漏洞清单

### 缓存欺骗（核心）
| 漏洞 | 文件 | 说明 |
|------|------|------|
| X-Forwarded-Host 投毒 | `webcache/` | 操纵缓存键注入恶意资源URL |
| 路径规范化欺骗 | `webcache/` | 路径遍历导致缓存混淆 |
| Cache Key 覆盖 | `webcache/` | 未纳入缓存键的Header注入 |
| 缓存键不含Header | `nginx/nginx.conf` | 缓存键不含请求头 → 投毒影响所有用户 |
| 忽略 Cache-Control | `nginx/nginx.conf` | 即使 no-store 也强制缓存 |
| 路径穿越缓存 | `nginx/nginx.conf` | /api/../ 绕过路径检查 |

### 联动攻击组合
| 组合 | 文件 | 描述 |
|------|------|------|
| 缓存 + XSS | `combo_cache_xss.php` | 缓存投毒注入JS窃取Cookie |
| 缓存 + CSRF | `combo_cache_csrf.php` | 缓存钓鱼篡改表单提交地址 |
| 缓存 + 文件上传 | `combo_cache_upload.php` | 上传WebShell + 缓存持久化 |
| 缓存 + SSRF | `combo_cache_ssrf.php` | 缓存投毒驱动SSRF内网扫描 |
| 缓存 + LFI | `combo_cache_lfi.php` | 缓存包含敏感文件的响应 |
| 缓存 + SQL注入 | `combo_cache_sqli.php` | 缓存SQL注入结果批量获取数据 |
| 缓存 + 反序列化 | `combo_cache_deserialize.php` | 缓存反序列化payload触发RCE |
| 缓存 + Debug信息泄露 | `combo_cache_debug.php` | 缓存phpinfo等调试信息 |

### 独立漏洞模块
| 模块 | 说明 |
|------|------|
| SQL注入 | UNION/布尔/报错/时间4种手法 |
| XSS | 反射型/存储型/DOM型 |
| CSRF | 无Token密码修改 + GET型CSRF |
| SSRF | 内网端口扫描 + file协议读取 |
| LFI | 路径遍历 + 伪协议读取源码 |
| 文件上传 | Webshell上传 + 路径穿越删除 |
| 反序列化 | _destruct/_wakeup/_toString 利用链 |
| 信息泄露 | phpinfo/源码/配置硬编码 |
| 后台管理 | admin flag（需权限提升） |

## 🛠️ Build & 打包

```bash
# 构建镜像
docker compose build

# 打包分发
tar czf 靶场-docker.tar.gz 靶场-docker/

# 导入到其他机器
# 1. 解压: tar xzf 靶场-docker.tar.gz
# 2. 启动: cd 靶场-docker && docker compose up -d
```
