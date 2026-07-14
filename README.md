# 🚀 TaskFlow - Project Management System

Modern project management system built with Laravel 13 & Vue 3 (Inertia.js) featuring role-based permission system, real-time audit logging, and Excel export capabilities.

[![Laravel](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3-green.svg)](https://vuejs.org)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

---

## ✨ Features

### 📊 Project Management
- **Categories**: Organize projects into categories
- **Projects**: Create and manage projects with status tracking
- **Tasks**: Assign tasks to team members with priority levels
- **Progress Tracking**: Monitor project and task completion

### 👥 User & Role Management
- **User Management**: Create and manage team members
- **Role System**: Administrator, Manager, Staff roles
- **Permission-Based Access**: Granular permission control using Spatie Laravel Permission
- **Profile Management**: Users can update their own profiles

### 📝 Audit Trail
- **Activity Logging**: Track all system activities (create, update, delete, restore)
- **User Attribution**: See who made what changes
- **Timestamp Tracking**: When changes occurred
- **Model Tracking**: Which records were affected

### 📈 Reports & Export
- **Excel Export**: Export categories, projects, tasks, and users to Excel
- **Background Processing**: Large exports processed in queue
- **Download Management**: Track export job status

### 🔐 Security
- **Permission-Based Authorization**: Fine-grained access control
- **Policy-Based Gates**: Laravel policies for resource authorization
- **Session Management**: Secure authentication
- **CSRF Protection**: Built-in Laravel security

---

## 🛠️ Tech Stack

### Backend
- **Laravel 13** - PHP framework
- **MySQL** - Database
- **Spatie Laravel Permission** - Role & permission management
- **Laravel Excel** - Excel export/import
- **Laravel Queue** - Background job processing

### Frontend
- **Vue 3** - JavaScript framework
- **Inertia.js** - SPA without API
- **Bootstrap 5** - CSS framework
- **Vite** - Frontend build tool

---

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- Git

---

## 🚀 Installation

### 1. Clone Repository

```bash
git clone https://github.com/zhrlumam/TaslFlow-Project-Management-System.git
cd TaslFlow-Project-Management-System
```

### 2. Install Dependencies

```bash
# PHP dependencies
composer install

# JavaScript dependencies
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This will create:
- Database tables
- Default roles (Administrator, Manager, Staff)
- All permissions
- Admin user: `admin@taskflow.com` / `password`

### 6. Build Frontend

```bash
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 👤 Default Users

After seeding, you can login with:

**Administrator**:
- Email: `admin@taskflow.com`
- Password: `password`

---

## 📖 Documentation

Comprehensive documentation available in the `/docs` folder:

- **[Quick Start Guide](QUICK-START.md)** - Fast setup & testing
- **[Permission Architecture](docs/PERMISSION-ARCHITECTURE.md)** - System architecture
- **[Git Setup Guide](GIT-SETUP-GUIDE.md)** - Version control workflow
- **[Testing Instructions](INSTRUKSI-TESTING.md)** - Testing procedures

---

## 🎯 Permission System

TaskFlow uses **hybrid permission system**:

### Roles:
1. **Administrator** - Full system access
2. **Manager** - Project & task management
3. **Staff** - Limited task operations

### Permissions:
- Categories: `list`, `create`, `edit`, `delete`
- Projects: `list`, `create`, `edit`, `delete`
- Tasks: `list`, `create`, `edit`, `delete`, `complete`
- Users: `list`, `create`, `edit`, `delete`
- Roles: `list`, `create`, `edit`, `delete`
- Audit: `view`
- Excel: `export`, `import`

**Architecture**: Administrator gets bypass via role check + permission check for reliability. Other roles use pure permission-based access.

---

## 🔧 Development

### Run Development Server

```bash
# Backend
php artisan serve

# Frontend (in separate terminal)
npm run dev
```

### Clear Caches

```bash
php artisan optimize:clear
php artisan permission:cache-reset
```

### Run Queue Worker

```bash
php artisan queue:work
```

---

## 📦 Key Packages

- **[spatie/laravel-permission](https://spatie.be/docs/laravel-permission)** - Role & permission management
- **[maatwebsite/excel](https://docs.laravel-excel.com/)** - Excel operations
- **[inertiajs/inertia-laravel](https://inertiajs.com/)** - SPA adapter
- **[laravel/sanctum](https://laravel.com/docs/sanctum)** - API authentication

---

## 🗂️ Project Structure

```
taskflow/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Business logic
│   │   ├── Middleware/      # Permission sharing
│   │   └── Resources/       # API resources
│   ├── Models/              # Eloquent models
│   ├── Policies/            # Authorization policies
│   └── Jobs/                # Queue jobs
├── database/
│   ├── migrations/          # Database schema
│   └── seeders/             # Data seeders
├── resources/
│   ├── js/
│   │   ├── Components/      # Vue components
│   │   ├── Layouts/         # Page layouts
│   │   └── Pages/           # Inertia pages
│   └── views/               # Blade templates
├── routes/
│   └── web.php              # Route definitions
└── docs/                    # Documentation
```

---

## 🧪 Testing

### Run Tests

```bash
php artisan test
```

### Test Coverage

- Unit tests for models
- Feature tests for controllers
- Browser tests for critical flows

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 coding standard
- Write meaningful commit messages
- Add tests for new features
- Update documentation as needed

---

## 🐛 Bug Reports

If you discover a bug, please open an issue with:
- Clear title and description
- Steps to reproduce
- Expected vs actual behavior
- Screenshots (if applicable)
- Environment details (OS, PHP version, etc.)

---

## 📝 Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history and changes.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author

**TaskFlow Team**
- GitHub: [@zhrlumam](https://github.com/zhrlumam)

---

## 🙏 Acknowledgments

- Laravel Framework Team
- Spatie for amazing packages
- Vue.js & Inertia.js communities
- All contributors

---

## 📞 Support

For support and questions:
- 📧 Email: support@taskflow.com
- 🐛 Issues: [GitHub Issues](https://github.com/zhrlumam/TaslFlow-Project-Management-System/issues)
- 📖 Docs: See `/docs` folder

---

## 🎯 Roadmap

### Version 2.0 (Planned)
- [ ] Real-time notifications
- [ ] File attachments for tasks
- [ ] Task comments & collaboration
- [ ] Calendar view for tasks
- [ ] Dashboard analytics
- [ ] Email notifications
- [ ] API for mobile apps
- [ ] Dark mode theme

### Future Considerations
- Task dependencies
- Gantt chart view
- Time tracking
- Budget management
- Team chat integration

---

<p align="center">Made with ❤️ using Laravel & Vue.js</p>

<p align="center">
  <strong>⭐ If you find this project useful, please consider giving it a star!</strong>
</p>
