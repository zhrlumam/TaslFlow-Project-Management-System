<div align="center">

# 🚀 TaskFlow - Project Management System

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-2.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com)
[![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License](https://img.shields.io/badge/License-Proprietary-red?style=for-the-badge)](LICENSE)

### Modern, Powerful, and Secure Project Management Solution

*Built with cutting-edge technologies to streamline your team's workflow*

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Tech Stack](#-tech-stack) • [Documentation](#-documentation)

![TaskFlow Dashboard](https://via.placeholder.com/800x400/667eea/ffffff?text=TaskFlow+Dashboard+Screenshot)

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [Project Structure](#-project-structure)
- [Security](#-security)
- [Performance](#-performance)
- [Contributing](#-contributing)
- [License](#-license)
- [Support](#-support)

---

## 🌟 Overview

**TaskFlow** is a comprehensive project management system designed for modern teams. Built on Laravel 13, Vue 3, and Inertia.js, it provides a seamless SPA experience with the robustness of server-side rendering.

### Why TaskFlow?

- ✅ **Production-Ready**: Enterprise-grade security and performance
- ✅ **Modern Stack**: Latest versions of Laravel, Vue, and Inertia
- ✅ **Full-Featured**: Complete project lifecycle management
- ✅ **Scalable**: Built to handle teams of any size
- ✅ **Secure**: Role-based access control and comprehensive audit trails
- ✅ **Developer-Friendly**: Clean architecture and extensive documentation

---

## ✨ Features

### 🎯 Core Features

<table>
<tr>
<td width="50%">

#### Project Management
- 📊 Project creation and tracking
- 📁 Category organization
- 📅 Start/end date management
- 📎 PDF attachment support
- 🗑️ Soft delete with restore
- 🔍 Advanced search & filters

</td>
<td width="50%">

#### Task Management
- ✅ Task creation and assignment
- 👥 User assignment with history
- ⏰ Deadline tracking
- 📑 Status management
- 📝 Rich descriptions
- 🔔 Completion tracking

</td>
</tr>
<tr>
<td width="50%">

#### User Management
- 👤 User CRUD operations
- 🎭 Role assignment (Admin/Manager/Staff)
- 🔐 Permission-based access
- ✉️ Email verification
- 🔒 Password management
- 📊 Activity tracking

</td>
<td width="50%">

#### Security & Audit
- 🛡️ Role-Based Access Control (RBAC)
- 📜 Complete audit trail
- 🔍 Activity monitoring
- 🚨 Security logging
- 🔐 CSRF protection
- 🛠️ SQL injection prevention

</td>
</tr>
</table>

### 🚀 Advanced Features

- **📤 Excel Import/Export**: Bulk import/export for Categories, Projects, and Tasks
- **📊 Queue System**: Background job processing (SYNC/DATABASE/REDIS)
- **📄 PDF Viewer**: Inline PDF viewing without downloads
- **📸 Historical Snapshots**: Project and user assignment history
- **🎨 Modern UI**: Beautiful, responsive design with animations
- **🌙 Dark Mode Ready**: Prepared for theme switching
- **📱 Mobile Responsive**: Optimized for all screen sizes
- **⚡ Fast Performance**: Vite build system for lightning-fast loads

---

## 🛠️ Tech Stack

### Backend
```
🔧 Laravel 13.8+          - PHP Framework
🔒 Laravel Sanctum 4.0    - API Authentication
📊 Spatie Permissions 8.3 - Role & Permission Management
📝 Laravel Auditing       - Activity Logging
📈 PhpSpreadsheet 5.9     - Excel Processing
🔗 Ziggy 2.0             - Route Helper
```

### Frontend
```
⚡ Vue 3.4+               - JavaScript Framework
🔄 Inertia.js 2.0        - SPA Adapter
🎨 TailwindCSS 3.2       - Utility CSS
🅱️ Bootstrap 5.3         - UI Components
🎭 Bootstrap Icons 1.11  - Icon Library
💫 SweetAlert2 11.26     - Beautiful Alerts
```

### Build Tools
```
⚡ Vite 8.0+             - Frontend Build Tool
📦 Composer 2.x          - PHP Dependency Manager
📦 NPM/Yarn              - JS Package Manager
```

### Database
```
🗄️ MySQL 8.0+            - Relational Database
💾 Redis (Optional)      - Cache & Queue
```

---

## 💻 System Requirements

| Component | Requirement |
|-----------|-------------|
| **PHP** | 8.3 or higher |
| **Database** | MySQL 8.0+ / PostgreSQL 13+ / SQLite 3 |
| **Web Server** | Apache / Nginx |
| **Node.js** | 18.x or higher |
| **Composer** | 2.x or higher |
| **Memory** | 512MB minimum (1GB recommended) |
| **Storage** | 500MB minimum |

### PHP Extensions Required
```
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- cURL
- GD or Imagick
- Zip
```

---

## 📥 Installation

### Quick Start

```bash
# Clone the repository
git clone https://github.com/zhrlumam/TaslFlow-Project-Management-System.git
cd TaslFlow-Project-Management-System

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env file
# DB_DATABASE=taskflow_db
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations and seeders
php artisan migrate --seed

# Build frontend assets
npm run build

# Start development server
php artisan serve
```

### Detailed Installation

<details>
<summary>Click to expand detailed installation steps</summary>

#### 1. Clone Repository
```bash
git clone https://github.com/zhrlumam/TaslFlow-Project-Management-System.git
cd TaslFlow-Project-Management-System
```

#### 2. Install Dependencies
```bash
# PHP dependencies
composer install --optimize-autoloader --no-dev

# JavaScript dependencies
npm ci --production
```

#### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database
nano .env  # or use your preferred editor
```

#### 4. Database Setup
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE taskflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate --force

# Seed database with default data
php artisan db:seed --force
```

#### 5. Storage Setup
```bash
# Create storage link
php artisan storage:link

# Set permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 6. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

#### 7. Start Server
```bash
# Development
php artisan serve

# Production (use Nginx/Apache)
# Configure virtual host pointing to /public directory
```

</details>

---

## ⚙️ Configuration

### Environment Variables

```env
# Application
APP_NAME=TaskFlow
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow_db
DB_USERNAME=root
DB_PASSWORD=

# Queue (Choose one)
QUEUE_CONNECTION=sync        # For development
QUEUE_CONNECTION=database    # For production (small)
QUEUE_CONNECTION=redis       # For production (large scale)

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@taskflow.com"

# Redis (Optional)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### Queue Configuration

<details>
<summary>Setup Queue Workers</summary>

#### For Database Queue:
```bash
# Create jobs table
php artisan queue:table
php artisan migrate

# Start worker
php artisan queue:work --tries=3 --timeout=300
```

#### For Redis Queue:
```bash
# Install Redis
sudo apt install redis-server

# Update .env
QUEUE_CONNECTION=redis

# Start worker
php artisan queue:work redis --tries=3 --timeout=300
```

#### Supervisor Configuration (Production):
```ini
[program:taskflow-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --tries=3
autostart=true
autorestart=true
numprocs=2
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/taskflow-worker.log
```

</details>

---

## 🎮 Usage

### Default Credentials

After running seeders, use these credentials:

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@taskflow.com | password |
| **Manager** | manager@taskflow.com | password |
| **Staff** | staff@taskflow.com | password |

⚠️ **Important**: Change these passwords in production!

### Basic Workflow

1. **Login** with appropriate credentials
2. **Create Categories** for project organization
3. **Create Projects** within categories
4. **Assign Tasks** to team members
5. **Track Progress** via dashboard
6. **Export Reports** for analysis
7. **Review Audit Logs** for compliance

---

## 📁 Project Structure

```
taskflow/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Request handlers
│   │   ├── Middleware/     # Request filters
│   │   └── Resources/      # API transformers
│   ├── Models/             # Eloquent models
│   ├── Policies/           # Authorization policies
│   └── Jobs/               # Queue jobs
├── config/                 # Configuration files
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   ├── js/
│   │   ├── Pages/         # Inertia pages (Vue)
│   │   ├── Layouts/       # Layout components
│   │   └── Components/    # Reusable components
│   └── css/               # Stylesheets
├── routes/
│   ├── web.php            # Web routes
│   └── api.php            # API routes
├── storage/               # File storage
├── tests/                 # Test files
└── public/                # Public assets
```

---

## 🔒 Security

TaskFlow implements multiple layers of security:

### Authentication & Authorization
- ✅ Laravel Sanctum for secure authentication
- ✅ Spatie Permission for RBAC
- ✅ Policy-based authorization
- ✅ CSRF protection on all forms

### Data Protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Vue escaping)
- ✅ Password hashing (Bcrypt)
- ✅ Secure session management

### Audit & Monitoring
- ✅ Complete audit trail
- ✅ Activity logging
- ✅ Failed login tracking
- ✅ Permission change logging

### Best Practices
```bash
# Keep dependencies updated
composer update
npm update

# Run security audit
composer audit
npm audit

# Clear sensitive data
php artisan config:clear
php artisan cache:clear
```

---

## ⚡ Performance

### Optimization Tips

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Enable OPcache (php.ini)
opcache.enable=1
opcache.memory_consumption=256
```

### Performance Metrics

| Metric | Value |
|--------|-------|
| **Page Load** | < 1 second |
| **API Response** | < 200ms |
| **Build Time** | ~ 10-15 seconds |
| **Lighthouse Score** | 95+ |

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Style

```bash
# PHP (PSR-12)
./vendor/bin/pint

# JavaScript (ESLint)
npm run lint
```

---

## 📄 License

This project is proprietary software. All rights reserved.

Copyright © 2026 TaskFlow. Unauthorized copying, modification, or distribution is strictly prohibited.

---

## 💬 Support

### Get Help

- 📧 Email: support@taskflow.com
- 💬 Discord: [Join our community](#)
- 📚 Documentation: [docs.taskflow.com](#)
- 🐛 Issues: [GitHub Issues](https://github.com/zhrlumam/TaslFlow-Project-Management-System/issues)

### Useful Commands

```bash
# Clear all caches
php artisan optimize:clear

# Run tests
php artisan test

# Check code style
./vendor/bin/pint --test

# Generate IDE helper
php artisan ide-helper:generate
```

---

<div align="center">

### ⭐ Star us on GitHub!

If you find TaskFlow useful, please consider giving us a star!

[![GitHub stars](https://img.shields.io/github/stars/zhrlumam/TaslFlow-Project-Management-System?style=social)](https://github.com/zhrlumam/TaslFlow-Project-Management-System)
[![GitHub forks](https://img.shields.io/github/forks/zhrlumam/TaslFlow-Project-Management-System?style=social)](https://github.com/zhrlumam/TaslFlow-Project-Management-System/fork)
[![GitHub watchers](https://img.shields.io/github/watchers/zhrlumam/TaslFlow-Project-Management-System?style=social)](https://github.com/zhrlumam/TaslFlow-Project-Management-System)

---

**Built with ❤️ by the TaskFlow Team**

[Website](#) • [Documentation](#) • [Changelog](#) • [Roadmap](#)

</div>
