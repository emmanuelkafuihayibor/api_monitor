# Inventory Management System

A PHP and PostgreSQL web application for managing organisational equipment, categories, locations, equipment loans, maintenance activities, and related administration.

**Tested environment:** PHP 8.2, PostgreSQL 14, Ubuntu 22.04.

## Table of Contents

1. [System Requirements](#1-system-requirements)
2. [Install Required Packages](#2-install-required-packages)
3. [Download the Software](#3-download-the-software)
4. [Create the PostgreSQL Database and User](#4-create-the-postgresql-database-and-user)
5. [Configure the Application](#5-configure-the-application)
6. [Run Migrations and Seeders](#6-run-migrations-and-seeders)
7. [Configure Apache](#7-configure-apache)
7.5. [Configure CronJobs](#7.5-configure-cronjobs)
8. [Access the Application](#8-access-the-application)
9. [Use the PHP Development Server](#9-use-the-php-development-server)
10. [Development Accounts](#10-development-accounts)


---

## 1. System Requirements

| Component | Requirement |
|---|---|
| Operating system | Ubuntu 22.04 or newer |
| PHP | PHP 8.2 or newer |
| PHP extensions | PDO, `pdo_pgsql`, `mbstring` |
| Database | PostgreSQL 14 or newer |
| PostgreSQL utilities | `pg_dump`, `pg_restore` |
| PHP function | `proc_open` enabled |
| Web server | Apache2 with `mod_rewrite` |
| Permissions utility | ACL tools (`setfacl`) |
| Version control | Git |

> **PHP version:** Ubuntu 22.04 may provide a PHP version older than 8.2 from its default repositories. Check with `php -v` and install PHP 8.2 explicitly if required.

The PHP built-in server is suitable for development and testing, not production.

## 2. Install Required Packages

Update Ubuntu:

```bash
sudo apt update
```

Install the required packages:

```bash
sudo apt install apache2 libapache2-mod-php php php-pgsql php-mbstring postgresql postgresql-contrib unzip acl git
```

Enable and start Apache and PostgreSQL:

```bash
sudo systemctl enable --now apache2
sudo systemctl enable --now postgresql
```

Verify the installations:

```bash
php -v
php -m
psql --version
sudo apache2ctl configtest
pg_dump --version
pg_restore --version
```

Confirm that `PDO`, `pdo_pgsql`, and `mbstring` appear in the PHP module list. Also ensure that `proc_open` is not disabled; the application uses it for database backup and restoration operations.

## 3. Download the Software

Move to your home directory:

```bash
cd ~
```

Clone the repository:

```bash
git clone https://github.com/emmanuelkafuihayibor/api_monitor.git
```

Enter the project directory:

```bash
cd api_monitor
```

Run the following project commands from this directory unless a step specifies a different working directory.

## 4. Create the PostgreSQL Database and User

Open the PostgreSQL administrator console:

```bash
sudo -u postgres psql
```

Create the application database user. Replace the sample password with a strong password:

```sql
CREATE USER api_monitoring_system_db_user WITH PASSWORD 'your_secure_password';
```

Create the database and assign ownership:

```sql
CREATE DATABASE api_monitoring_system_db OWNER api_monitoring_system_db_user;
```

Grant database privileges:

```sql
GRANT ALL PRIVILEGES ON DATABASE api_monitoring_system_db TO api_monitoring_system_db_user;
```

Exit PostgreSQL:

```sql
\q
```

The application database is now ready.

> **Testing note:** Automated integration tests also require the configured database user to have the `CREATEDB` privilege. See [Section 11](#11-run-integration-tests). Do not grant this privilege to a production application user unless necessary.

## 5. Configure the Application

From the project root, copy the example environment file:

```bash
cp config/.env-example config/.env
```

Open it:

```bash
nano config/.env
```

Set the database connection values:

```ini
DB_HOST=127.0.0.1
DB_PORT=5432
DB_NAME=api_monitoring_system_db
DB_USER=api_monitoring_system_db_user
DB_USER_PWD=your_secure_password
```

```ini
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USER=admin@example.com
MAIL_PWD=''

MAIL_FROM_ADDRESS=admin@example.com
MAIL_FROM_NAME="API Monitor"
```

Save the file. Keep `.env` private and ensure it cannot be accessed through the web server. Apache's document root must point to `public/`, not the project root.

### 5.5 Testing Email Service
In the project root directory
```bash 
   php cmd/run_mail_test.php
```
if your email configuration is good you will see.
```bash
   Test email sent successfully
```   

## 6. Run Migrations and Seeders

The scripts use paths relative to the working directory, so execute them from `database/`.

From the project root:

```bash
cd database
```

Run the migrations:

```bash
php migrate.php
```

Populate the database with initial sample records:

```bash
php seed.php
```

Return to the project root:

```bash
cd ..
```

## 7. Configure Apache

This configuration serves the application on port **8888**.

### 7.1 Enable URL Rewriting

```bash
sudo a2enmod rewrite
```

### 7.2 Configure Port 8888

Open the Apache ports file:

```bash
sudo nano /etc/apache2/ports.conf
```

Add this directive below the existing `Listen 80` line:

```apache
Listen 8889
```

Save the file.

### 7.3 Create a Virtual Host

Open the available-sites directory:

```bash
cd /etc/apache2/sites-available
```

Create the configuration file:

```bash
sudo nano api_monitor.conf
```

Add:

```apache
<VirtualHost *:8889>
    ServerName localhost

    DocumentRoot /path_to_project_directory/public

    <Directory /path_to_project_directory/public>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/api_monitor_error.log
    CustomLog ${APACHE_LOG_DIR}/api_monitor_access.log combined
</VirtualHost>
```

Replace `/path_to_project_directory` with the actual absolute project path.

For example, if the project is at `/var/www/api_monitor`, use:

```apache
DocumentRoot /var/www/api_monitor/public

<Directory /var/www/api_monitor/public>
    Options FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

**Important:** Only `public/` should be exposed by Apache. Do not use the project root as the document root.

### 7.4 Enable the Virtual Host and Reload Apache

```bash
sudo a2ensite api_monitor.conf
sudo apache2ctl configtest
```

If the configuration test reports `Syntax OK`, reload Apache:

```bash
sudo systemctl reload apache2
```

### 7.5 Allow Firewall Access

If UFW is enabled:

```bash
sudo ufw allow 8889/tcp
```

### 7.6 Configure File Permissions

Apache runs as `www-data` on Ubuntu. It needs permission to traverse the project path and read the files PHP uses.

For a project installed at `/var/www/api_monitor`, grant traversal access to the parent directories:

```bash
sudo setfacl -m u:www-data:--x /var
sudo setfacl -m u:www-data:--x /var/www
sudo setfacl -m u:www-data:--x /var/www/api_monitor
```

Grant read and traversal access to the required application directories:

```bash
sudo setfacl -R -m u:www-data:r-X /var/www/api_monitor/config
sudo setfacl -R -m u:www-data:r-X /var/www/api_monitor/src
sudo setfacl -R -m u:www-data:r-X /var/www/api_monitor/templates
sudo setfacl -R -m u:www-data:r-X /var/www/api_monitor/public
```

Change the paths if your installation directory is different.


> If you install the project under `/home`, Apache also needs traversal permission on every parent directory in that path. Avoid making your entire home directory world-readable.

## 7.5 Creating the cronjobs
/usr/bin/php /home/tac7/Desktop/api_monitor/cmd/run_service_checker.php


1. Run 
  ```bash
    cd
    sudo nano crontab -e 
  ```

2. Inside crontab add the following at the end of the file.
```bash
* * * * * /usr/bin/php /PATH-TO-YOUR-PROJECT/api_monitor/cmd/run_service_checker.php >> /PATH-TO-YOUR-PROJECT/api_monitor/logs/cron.log 2>&1
* * * * * /usr/bin/php /PATH-TO-YOUR-PROJECT/api_monitor/cmd/run_notify.php >> /PATH-TO-YOUR-PROJECT/api_monitor/logs/notify.log 2>&1
```
## 8. Access the Application

On the server, open:

```text
http://localhost:8889
```

From another computer on the same network, use the server's IP address:

```text
http://SERVER_IP_ADDRESS:8889
```

Example:

```text
http://192.168.1.100:8889
```

Replace the example address with your server's actual IP address.

## 9. Use the PHP Development Server

For local development, Apache is optional. From the project root, enter `public/`:

```bash
cd public
```

Start PHP's built-in server:

```bash
php -S 127.0.0.1:8000
```

Open:

```text
http://127.0.0.1:8000
```

Keep the terminal open while using the application. Press `Ctrl+C` to stop the server.

> Start the development server from `public/`, and run migration and seeding scripts from `database/`. The application currently uses paths relative to these working directories. Do not use the built-in server for production.

## 10. Development Accounts

The database seeder creates these sample accounts:

| Username | Email | Password |
|---|---|---|
| admin | `admin@example.com` | `admin123` |


> **Security warning:** These are predictable development credentials. Change the password as soon as you login.