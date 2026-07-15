# TaskFlow - Project Management System

Modern project management system built with Laravel 13, Vue 3, and Inertia.js.

## Tech Stack

- **Backend**: Laravel 13 + PHP 8.3
- **Frontend**: Vue 3 + Inertia.js + TailwindCSS
- **Database**: MySQL
- **Build Tool**: Vite

## Features

- Role-Based Access Control (Admin, Manager, Staff)
- Categories & Projects Management
- Task Assignment & Tracking
- Excel Import/Export
- PDF Attachments with Inline Viewer
- Audit Trail
- Soft Deletes & Restore
- Queue System (SYNC/DATABASE/REDIS)

## Installation

```bash
# Install dependencies
composer install
npm install

# Copy environment file
copy .env.example .env

# Generate app key
php artisan key:generate

# Run migrations & seeders
php artisan migrate --seed

# Build assets
npm run build

# Start server
php artisan serve
```

## Default Credentials

- **Admin**: admin@taskflow.com / password
- **Manager**: manager@taskflow.com / password
- **Staff**: staff@taskflow.com / password

## License

Proprietary - All rights reserved
