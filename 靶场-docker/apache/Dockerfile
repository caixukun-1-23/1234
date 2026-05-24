FROM php:8.2-apache

# 安装 PHP 扩展
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 启用 Apache 重写模块
RUN a2enmod rewrite

# 配置 Apache 监听 8080 端口
RUN sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf

# 创建虚拟主机配置
COPY apache-site.conf /etc/apache2/sites-available/000-default.conf

# 允许 .htaccess 覆盖
RUN sed -i 's/<Directory \/var\/www\/>/\n<Directory \/var\/www\/>\n\tAllowOverride All/' /etc/apache2/apache2.conf

EXPOSE 8080

CMD ["apache2-foreground"]
