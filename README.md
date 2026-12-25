# Production & Quality Monitoring System

A web-based application developed using Laravel to support production monitoring and quality control processes in a manufacturing environment.

## About The Project

**Production & Quality Monitoring** is a web-based information system designed to manage production activities, monitor product quality, and organize manufacturing data in an integrated platform.

The application provides centralized master data management, production recording, and quality inspection features to support more structured, efficient, and accurate manufacturing processes.

## Main Features

### 1. Dashboard
- Production and quality monitoring summary.
- Display of production statistics.
- Overview of quality inspection activities.

### 2. User Management
- Create, read, update, and delete users.
- User role management.
- Account activation and deactivation.

### 3. Master Data Management
Management of 10 master data categories:
- Lines
- Models
- Shifts
- Areas
- Stations
- Categories
- Criterias
- NG Descriptions
- Inspection Types
- Series

### 4. Production Management
- Record production activities.
- View production data.
- Update and delete production records.

### 5. LQC (Line Quality Control)
- Record LQC inspection results.
- Manage quality inspection data.
- Record product defects.

### 6. QCA (Quality Control Assurance)
- Manage QCA inspection records.
- Monitor quality inspection results.

### 7. Profile Management
- View user profile.
- Update personal information.

### 8. Multi-language Support
The application supports three languages:
- Indonesian (Bahasa Indonesia)
- English
- Chinese (中文)

## Technology Stack

| Technology | Description |
|---|---|
| PHP 8.5 | Backend programming language |
| Laravel 13 | PHP framework |
| MySQL | Relational database |
| Bootstrap 5.3.3 | Frontend framework |
| JavaScript | Frontend interaction |
| Bootstrap Icons | Interface icons |
| Inter | Typography |

## User Roles

The application is designed to support the following roles:

- Super Admin
- Admin
- Manager
- Leader Production
- Leader LQC
- Leader QCA

Access permissions are managed according to user roles.

## Installation

### Requirements
- PHP 8.5 or compatible version
- Composer
- MySQL
- Node.js and NPM
- XAMPP or another local development environment

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/web_simatelex.git
```

### 2. Enter Project Directory

```bash
cd web_simatelex
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Environment Configuration

```bash
cp .env.example .env
```

Configure your database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_simatelex
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Create Storage Link

```bash
php artisan storage:link
```

### 9. Run Application

Open two terminals if you want to run the frontend development server separately.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Access the application at:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
web_simatelex/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Development Status

This project is currently under development. Features and modules are being implemented and improved progressively.

## Developer

**Production & Quality Monitoring System**

Developed as a web-based manufacturing production and quality monitoring application for PT Simatelex.

---

*Built with Laravel and Bootstrap.*
