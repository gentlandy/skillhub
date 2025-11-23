# SkillHub - Sistem Manajemen Kursus

A simple Course Management System built with Laravel. Manage participants, classes, and registrations easily.

## Requirements

Before you start, make sure you have installed:

- **PHP** >= 8.2
- **Composer** (PHP package manager)
- **Node.js** >= 18 & **NPM**
- **MySQL** (or use SQLite for simpler setup)

## Installation

### Step 1: Clone the Project

```bash
git clone <repository-url>
cd skillhub
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Setup Environment File

```bash
cp .env.example .env
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Configure Database

Open `.env` file and update the database settings:

**Option A: Using MySQL**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skillhub
DB_USERNAME=root
DB_PASSWORD=
```

> Make sure to create the `skillhub` database in MySQL first:
> ```sql
> CREATE DATABASE skillhub;
> ```

**Option B: Using SQLite (Simpler)**
```env
DB_CONNECTION=sqlite
```

Then create the database file:
```bash
touch database/database.sqlite
```

### Step 6: Run Database Migration

```bash
php artisan migrate
```

### Step 7: Install Frontend Dependencies

```bash
npm install
```

### Step 8: Build Frontend Assets

```bash
npm run build
```

## Running the Application

Start the development server:

```bash
php artisan serve
```

Open your browser and visit: **http://localhost:8000**

## Quick Setup (Alternative)

If you want to setup everything with one command:

```bash
composer setup
```

This will automatically:
1. Install PHP dependencies
2. Copy environment file
3. Generate application key
4. Run migrations
5. Install NPM packages
6. Build frontend assets

Then just run:
```bash
php artisan serve
```

## Features

- **Participants** - Add, edit, view, and delete participants
- **Classes** - Manage course classes and instructors
- **Registrations** - Register participants to classes

## Troubleshooting

**Error: "Could not find driver"**
- Install the PHP MySQL extension: `php-mysql` or `php-pdo_mysql`

**Error: "SQLSTATE[HY000] [1049] Unknown database"**
- Create the database first: `CREATE DATABASE skillhub;`

**Error: "npm: command not found"**
- Install Node.js from https://nodejs.org

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
