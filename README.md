# Laravel 12 Blog CMS

A **Laravel 12 Blog Content Management System** with role-based access control, admin panel, social login, comments, and REST APIs for mobile applications.

---

## Features

### Public Website
- View published blog posts
- Search posts
- Pagination
- SEO-friendly URLs
- View comments on posts

---

### Authentication
- Email & password login (Laravel Breeze)
- Google login
- Automatic role assignment (`user`) for social logins
- Secure session & token-based auth

---

### User Features
- Dashboard showing **own posts only**
- Create posts:
  - Save as **Draft**
  - Publish post
- Edit / delete **own posts only**
- Comment on posts
- Edit / delete **own comments**
- View profile & update details

---

### Admin Features
- Admin dashboard with statistics:
  - Total users
  - Total posts
  - Total comments
- Manage users:
  - Edit users
  - Assign roles
  - Prevent deleting admin accounts
- Manage posts:
  - View all posts
  - Edit any post
  - Soft delete posts
  - Restore deleted posts
  - Permanently delete posts
- Manage comments (delete inappropriate comments)

---

### Roles & Permissions
- Role-based access using **Spatie Laravel Permission**
- Roles:
  - `admin`
  - `user`
- Policies used for authorization:
  - PostPolicy
  - CommentPolicy
  - UserPolicy

---

## Tech Stack

- **Laravel 12**
- PHP 8.2+
- MySQL
- Laravel Breeze
- Laravel Sanctum
- Spatie Laravel Permission
- Tailwind CSS
- Socialite (Google login)

---

## Install Dependencies
composer install
npm install && npm run dev
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

