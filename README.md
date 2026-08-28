# TaskFlow Pro - Project Management System

A comprehensive Laravel-based project management system for teams and enterprises.

##  Features

- ✅ **Project Management** - Create, manage, and track projects
- ✅ **Task Management** - Assign tasks with priorities and deadlines
- ✅ **Team Management** - Manage team members with roles (Admin, Manager, Member)
- ✅ **Department Management** - Organize teams by departments
- ✅ **Time Tracking** - Log hours spent on tasks
- ✅ **Real-time Analytics** - Dashboard with charts and statistics
- ✅ **Role-Based Access Control** - Different permissions for different roles
- ✅ **Responsive Design** - Works on desktop, tablet, and mobile
- ✅ **Dark/Light Mode** - Toggle between themes

##  Tech Stack

- **Backend:** Laravel 11, PHP 8.2+
- **Database:** MySQL
- **Frontend:** Blade, Bootstrap 5, JavaScript
- **CSS:** Custom with Dark/Light theme support
- **Charts:** Chart.js
- **Icons:** Font Awesome 6
- **Authentication:** Laravel Fortify

##  Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 5.7+
- Node.js & NPM (optional)

### Setup Steps

```bash
# 1. Clone the repository
git clone https://github.com/Shammyshammy/taskflow-pro.git
cd taskflow-pro

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies (optional)
npm install
npm run build

# 4. Environment configuration
cp .env.example .env
php artisan key:generate

# 5. Configure your database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# 6. Run migrations and seeders
php artisan migrate --seed

# 7. Start the development server
php artisan serve



## 📸 Screenshots

| Page | Screenshot |
|------|------------|
| Dashboard | ![Dashboard](screenshots/dashboard.png) |
| Projects | ![Projects](screenshots/projects.png) |
| Tasks | ![Tasks](screenshots/tasks.png) |
| Team Members | ![Team Members](screenshots/team.png) |
| Login | ![Login](screenshots/login.png) |
