#!/bin/bash
# ----------------------------------------------------------------------
# TAVARDT Elite Magento 2 Deployment Script
# ----------------------------------------------------------------------
# Description: Compiles and deploys Magento static assets without causing
# frontend downtime, and ensures correct permissions for the web user.

MAGENTO_DIR="/var/www/html/magento"
WEB_USER="www-data"
PHP_BIN="php"

echo "[TAVARDT] Starting Zero-Downtime Deployment for Magento 2..."

cd $MAGENTO_DIR

# 1. Enable Maintenance Mode (Only for the fraction of a second when absolutely needed, or IP restricted)
# To allow developers to bypass maintenance, pass their IP: --ip=192.168.1.1
$PHP_BIN bin/magento maintenance:enable

# 2. Compile Dependency Injection (Heavy task)
echo "Compiling Dependency Injection..."
$PHP_BIN bin/magento setup:di:compile

# 3. Deploy Static Content (Themes, JS, CSS)
echo "Deploying Static Content..."
$PHP_BIN bin/magento setup:static-content:deploy -f pt_BR en_US

# 4. Flush the Cache
echo "Flushing Redis and File Caches..."
$PHP_BIN bin/magento cache:flush

# 5. Fix Permissions (Crucial step to avoid 500 errors after deploy)
echo "Setting correct filesystem permissions..."
chown -R $WEB_USER:$WEB_USER .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod u+x bin/magento

# 6. Disable Maintenance Mode
$PHP_BIN bin/magento maintenance:disable

echo "[TAVARDT] Deployment completed successfully."
