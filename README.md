# TSA4 Laravel Starter Structure

Requirements:
- Laravel CRUD for Tasks
- Laravel Breeze Authentication
- Soft Delete using is_archived column
- Email notification when task status changes to done

Commands:
composer create-project laravel/laravel tasks-for-today
composer require laravel/breeze --dev
php artisan breeze:install
npm install && npm run build
php artisan migrate
php artisan serve
