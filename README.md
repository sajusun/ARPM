📊 Laravel Role & Permission Based Admin Panel

A clean, scalable admin panel built with Laravel, featuring role-based access control (RBAC), permission management, admin user management, and secured route-level middleware authorization.
🚀 Features

✅ Role & Permission Management
✅ Multi-admin user system
✅ Role-based permission assignment (Create, Read, Edit, Delete, etc.)
✅ Separate Admin Authentication & Guard
✅ Dynamic route protection using middleware
✅ Global Blade directive for permission checks
✅ Permission groups and multiple permission assignment
✅ Super admin role always full-access protected
✅ Clean, mobile-friendly Tailwind CSS powered UI
📦 Tech Stack

    Laravel 11+

    Laravel Eloquent ORM

    Tailwind CSS

    Spatie Permissions (if included or optionally custom implementation)

    SQLite/MySQL/PostgreSQL supported

📁 Project Modules

    Admin Users

        Create, update, delete admin users

        Role assignment to admin users

    Roles

        Create, update, delete roles

        Assign multiple permissions per role

    Permissions

        Define actions like create, edit, delete, read, etc.

    Middleware Protection

        Secure admin routes by role/permission

    Global Blade Directives

        Example: @hasPermission('edit') and @role('super_admin')

🔐 Security Highlights

    Super Admin’s role/permissions cannot be edited or removed

    Unauthorized access redirects to custom 403 Unauthorized page

    Admin route group protected by admin guard middleware

    Role & permission checks applied on both controller level and Blade views

📖 How to Install

git clone https://github.com/yourname/your-admin-panel.git
cd your-admin-panel

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

Access admin panel: http://127.0.0.1:8000/admin
🛠️ Artisan Commands

To seed super admin user:

php artisan db:seed --class=AdminUserSeeder

To seed sample roles & permissions:

php artisan db:seed --class=PermissionRoleSeeder

![img.png](img.png)

(Add dashboard, roles list, permission assignment, user management images here)
📌 Author

👤 Sakhawat Hossain
Laravel Developer | SaaS Enthusiast | E-commerce Builder
📃 License

Open source for personal or commercial use. Give credit where due 🔥.
