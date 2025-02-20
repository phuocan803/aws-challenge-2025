#!/bin/bash
# UserData script for Web Server EC2 (Amazon Linux 2023)

# Update system packages and install Apache, PHP, MariaDB client, and Git
dnf update -y
dnf install -y httpd wget php-fpm php-mysqli php-json php php-devel mariadb105-server git

# Enable and start Apache HTTP service
systemctl enable httpd
systemctl start httpd

# Clone repository and copy web application to document root
cd /var/www/html
git clone https://github.com/phuocan803/awschallenge2025.git /tmp/awschallenge
cp -r /tmp/awschallenge/websever-ec2/* /var/www/html/
rm -rf /tmp/awschallenge

# Set proper ownership and permissions for Apache web server
chown -R apache:apache /var/www/html
chmod 666 /var/www/html/rds.conf.php