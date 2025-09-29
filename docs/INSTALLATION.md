# Installation Guide - School Profile Website

This document provides step-by-step instructions to install and set up the School Profile Website built with Laravel 11 and Filament Admin Panel.

## Table of Contents
- [System Requirements](#system-requirements)
- [Installation Steps](#installation-steps)
- [Database Setup](#database-setup)
- [Environment Configuration](#environment-configuration)
- [Admin Panel Setup](#admin-panel-setup)
- [Frontend Assets](#frontend-assets)
- [3D Model Setup](#3d-model-setup)
- [Running the Application](#running-the-application)
- [Troubleshooting](#troubleshooting)

## System Requirements

Before installing, ensure your system meets the following requirements:

### Server Requirements
- **PHP**: >= 8.2
- **Composer**: Latest version
- **Node.js**: >= 18.x
- **NPM**: >= 9.x (or PNPM)
- **Database**: MySQL 8.0+ or PostgreSQL 13+

### PHP Extensions
Ensure the following PHP extensions are installed:
- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- Tokenizer
- XML
- GD or Imagick (for image processing)

### Development Tools (Optional)
- **Git**: For version control
- **Laravel Valet/Herd**: For local development (macOS)
- **XAMPP/WAMP**: For local development (Windows)

## Installation Steps

### 1. Clone the Repository

```bash
# Clone the project
git clone <repository-url> school-profile-website
cd school-profile-website

# Or if you have the project files, navigate to the directory
cd /path/to/school-profile-website
```

### 2. Install PHP Dependencies

```bash
# Install Composer dependencies
composer install

# If you encounter memory issues
composer install --no-dev --optimize-autoloader
```

### 3. Install Node.js Dependencies

```bash
# Using NPM
npm install

# Or using PNPM (if available)
pnpm install
```

### 4. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Environment Variables

Edit the `.env` file with your specific configuration:

```env
# Application Settings
APP_NAME="School Profile Website"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_profile
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail Configuration (for contact forms)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
FILESYSTEM_DISK=public

# Session & Cache
SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

## Database Setup

### 1. Create Database

Create a new database for the project:

```sql
-- MySQL
CREATE DATABASE school_profile CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- PostgreSQL
CREATE DATABASE school_profile;
```

### 2. Run Migrations

```bash
# Run database migrations
php artisan migrate

# If you want to reset and migrate fresh
php artisan migrate:fresh
```

### 3. Seed Database (Optional)

```bash
# Seed the database with all available sample data
php artisan db:seed

# Or run specific seeders individually:

# User management
php artisan db:seed --class=UserSeeder

# Homepage content
php artisan db:seed --class=HomepageSeeder
php artisan db:seed --class=HomepageSettingSeeder

# School profile information
php artisan db:seed --class=SchoolProfileSeeder

# News and announcements
php artisan db:seed --class=NewsCategorySeeder
php artisan db:seed --class=NewsSeeder

# FAQ system
php artisan db:seed --class=FaqCategorySeeder
php artisan db:seed --class=FaqSeeder

# Gallery content
php artisan db:seed --class=GallerySeeder

# Contact messages (sample)
php artisan db:seed --class=ContactMessageSeeder

# PPDB (Student admission) settings
php artisan db:seed --class=PpdbSettingSeeder

# Run all seeders in sequence (recommended for initial setup)
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=HomepageSeeder
php artisan db:seed --class=HomepageSettingSeeder
php artisan db:seed --class=SchoolProfileSeeder
php artisan db:seed --class=NewsCategorySeeder
php artisan db:seed --class=NewsSeeder
php artisan db:seed --class=FaqCategorySeeder
php artisan db:seed --class=FaqSeeder
php artisan db:seed --class=GallerySeeder
php artisan db:seed --class=PpdbSettingSeeder
```

### 4. Create Storage Symlink

```bash
# Create symbolic link for file storage
php artisan storage:link
```

## Admin Panel Setup

### 1. Create Admin User

```bash
# Create a Filament admin user
php artisan make:filament-user

# Follow the prompts to enter:
# - Name: Admin
# - Email: admin@school.com
# - Password: your-secure-password
```

### 2. Access Admin Panel

After running the application, access the admin panel at:
```
http://localhost:8000/admin
```

Login with the credentials you created in step 1.

## Frontend Assets

### 1. Build Assets for Development

```bash
# Start Vite development server (with hot reload)
npm run dev

# Or using PNPM
pnpm dev
```

### 2. Build Assets for Production

```bash
# Build optimized assets for production
npm run build

# Or using PNPM
pnpm build
```

## 3D Model Setup

### 1. 3D Model File

Ensure you have a 3D model file in GLB format:

```bash
# The 3D model should be placed at:
public/models/model.glb
```

### 2. DRACO Decoder (Optional)

If your 3D model uses DRACO compression:

```bash
# Copy DRACO decoder files
mkdir -p public/libs/draco
cp -r node_modules/three/examples/jsm/libs/draco/* public/libs/draco/
```

### 3. Install Three.js (Already included)

Three.js is already installed as a dependency. If you need to reinstall:

```bash
npm install three
```

## Running the Application

### 1. Start Laravel Development Server

```bash
# Start the Laravel development server
php artisan serve

# The application will be available at:
# http://localhost:8000
```

### 2. Start Vite Development Server

In a separate terminal:

```bash
# Start Vite for asset compilation and hot reload
npm run dev
```

### 3. Access the Application

- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin
- **3D Explore**: http://localhost:8000/3d-explore

## Features Available

### Frontend Pages
- **Home**: Main landing page with hero section
- **Profile**: School profile with vision, mission, history
- **News**: News and announcements
- **FAQ**: Frequently asked questions
- **Contact**: Contact form and information
- **PPDB**: Student admission information
- **Gallery**: Photo and video gallery
- **3D Explore**: Interactive 3D model viewer

### Admin Panel Features
- Content management for all pages
- News and announcement management
- FAQ management
- Gallery management
- Contact message management
- User management
- File upload and management

## Troubleshooting

### Common Issues

#### 1. Permission Issues (Linux/macOS)

```bash
# Fix storage and cache permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Or for development
chmod -R 777 storage bootstrap/cache
```

#### 2. Composer Memory Issues

```bash
# Increase PHP memory limit temporarily
php -d memory_limit=2G /usr/local/bin/composer install
```

#### 3. Node.js/NPM Issues

```bash
# Clear NPM cache
npm cache clean --force

# Delete node_modules and reinstall
rm -rf node_modules package-lock.json
npm install
```

#### 4. Database Connection Issues

- Verify database credentials in `.env`
- Ensure database server is running
- Check if the database exists
- Verify PHP database extensions are installed

#### 5. 3D Model Not Loading

- Ensure `model.glb` exists in `public/models/`
- Check browser console for errors
- Verify file permissions
- Test with a different GLB file

#### 6. Asset Compilation Issues

```bash
# Clear Vite cache
rm -rf node_modules/.vite

# Rebuild assets
npm run build
```

### Performance Optimization

#### For Production Deployment

```bash
# Optimize Composer autoloader
composer install --optimize-autoloader --no-dev

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build optimized assets
npm run build
```

#### Clear Caches (if needed)

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Additional Configuration

### Email Configuration

For contact form functionality, configure email settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

### File Upload Limits

Adjust PHP settings for file uploads:

```ini
# In php.ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

## Support

If you encounter any issues during installation:

1. Check the Laravel logs: `storage/logs/laravel.log`
2. Check browser console for JavaScript errors
3. Verify all system requirements are met
4. Ensure all environment variables are correctly set

For additional help, refer to:
- [Laravel Documentation](https://laravel.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)
- [Three.js Documentation](https://threejs.org/docs)

---

**Installation Complete!** 🎉

Your School Profile Website should now be running successfully. Access the admin panel to start adding content and customize the website according to your school's needs.
