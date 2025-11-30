# 🍽️ NusantaraFunds

<div align="center">

![NusantaraFunds Logo](https://img.shields.io/badge/NusantaraFunds-Management%20System-success?style=for-the-badge&logo=laravel)

**Sistem Manajemen Rumah Makan Tradisional Modern**

A comprehensive restaurant management system specifically designed for traditional Indonesian restaurants like RM Ampera, featuring complete inventory management, financial tracking, and operational control.

[![Laravel](https://img.shields.io/badge/Laravel-9.x-red?style=flat-square&logo=laravel)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3+-blue?style=flat-square&logo=php)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?style=flat-square&logo=bootstrap)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

</div>

---

## 📋 Table of Contents

- [🎯 About](#-about)
- [✨ Features](#-features)
- [🏗️ Architecture](#️-architecture)
- [🛠️ Tech Stack](#️-tech-stack)
- [📦 Installation](#-installation)
- [⚙️ Configuration](#️-configuration)
- [👥 User Roles](#-user-roles)
- [📊 Modules Overview](#-modules-overview)
- [🔧 Development](#-development)
- [📱 Screenshots](#-screenshots)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)

---

## 🎯 About

**NusantaraFunds** is a modern, web-based restaurant management system built with Laravel, designed to streamline operations for traditional Indonesian restaurants. The system provides complete control over inventory, finances, human resources, and customer management with an intuitive interface.

### 🎯 Key Objectives
- **Digital Transformation**: Modernize traditional restaurant operations
- **Inventory Control**: Real-time stock management with audit trails
- **Financial Transparency**: Complete income and expense tracking
- **Operational Efficiency**: Streamline daily operations
- **Data-Driven Decisions**: Comprehensive reporting and analytics

---

## ✨ Features

### 🏢 **Core Management**
- **Multi-Role System**: Admin, Manajer, Kasir, Owner access levels
- **User Authentication**: Secure login with Google OAuth integration
- **Dashboard Analytics**: Real-time business insights
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile

### 📦 **Inventory Management**
- **Real-Time Stock Tracking**: Live inventory updates
- **Hybrid Stock System**: Real-time reduction + audit trail
- **Stock Reconciliation**: Daily stock opname with variance analysis
- **Material Usage Tracking**: Automatic stock deduction on usage
- **Supplier Management**: Complete vendor relationship tracking
- **Purchase Orders**: Streamlined procurement process

### 💰 **Financial Management**
- **Income Tracking**: Daily revenue monitoring
- **Expense Management**: Comprehensive cost tracking
- **Profit & Loss Reports**: Financial performance analysis
- **Modal Management**: Capital investment tracking
- **Profit Sharing**: Automated distribution calculations
- **Debt Management**: Customer credit tracking

### 👥 **Human Resources**
- **Employee Management**: Complete staff database
- **Attendance System**: Daily presence tracking
- **Shift Management**: Flexible scheduling system
- **Salary Calculations**: Automated payroll processing
- **Performance Tracking**: Employee productivity metrics

### 🍽️ **Operations**
- **Menu Management**: Complete product catalog
- **Order Processing**: Efficient transaction handling
- **Customer Management**: Client database and history
- **Table Management**: Seating arrangement optimization
- **Kitchen Operations**: Order preparation workflow

---

## 🏗️ Architecture

### 🎯 **System Design**
```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│                 │    │                 │    │                 │
│ • Blade Views   │◄──►│ • Laravel API   │◄──►│ • MySQL         │
│ • Bootstrap 5  │    │ • Controllers   │    │ • Relationships │
│ • JavaScript    │    │ • Middleware    │    │ • Indexes       │
│ • AJAX          │    │ • Validation    │    │ • Constraints   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### 🔄 **Data Flow**
```
User Input → Validation → Business Logic → Database → Audit Trail → Reports
```

### 🛡️ **Security Features**
- **Authentication**: Secure login system
- **Authorization**: Role-based access control
- **Data Validation**: Comprehensive input sanitization
- **Audit Trails**: Complete activity logging
- **CSRF Protection**: Cross-site request forgery prevention

---

## 🛠️ Tech Stack

### 🎨 **Frontend**
- **Framework**: Laravel Blade Templates
- **Styling**: Bootstrap 5.3 + Custom CSS
- **JavaScript**: Vanilla JS + AJAX
- **Icons**: Font Awesome 6
- **Charts**: Chart.js (for analytics)

### ⚙️ **Backend**
- **Framework**: Laravel 9.x
- **Language**: PHP 8.3+
- **Database**: MySQL 8.0+
- **ORM**: Eloquent ORM
- **Queue**: Redis (for background jobs)

### 🔧 **Development Tools**
- **Package Manager**: Composer
- **Version Control**: Git
- **API Testing**: Postman
- **Code Quality**: PHPStan + ESLint

---

## 📦 Installation

### 📋 **Prerequisites**
- PHP 8.3+ 
- MySQL 8.0+ or MariaDB 10.3+
- Composer 2.0+
- Node.js 16+ (for asset compilation)
- Git

### 🚀 **Quick Start**

```bash
# 1. Clone the repository
git clone https://github.com/Dimas-Adji/NusantaraFunds.git
cd NusantaraFunds

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Database configuration
# Edit .env file with your database credentials
DB_DATABASE=nusantarafunds
DB_USERNAME=root
DB_PASSWORD=password

# 5. Run migrations and seeders
php artisan migrate
php artisan db:seed

# 6. Link storage and compile assets
php artisan storage:link
npm run build

# 7. Start the development server
php artisan serve
```

### 🌐 **Access URLs**
- **Application**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`
- **API Documentation**: `http://localhost:8000/api/docs`

---

## ⚙️ Configuration

### 🔧 **Environment Variables**
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nusantarafunds
DB_USERNAME=root
DB_PASSWORD=

# Application
APP_NAME=NusantaraFunds
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Google OAuth (optional)
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### 📊 **Default Credentials**
```bash
# Admin User
Email: admin@nusantarafunds.com
Password: password

# Manager User  
Email: manager@nusantarafunds.com
Password: password

# Cashier User
Email: cashier@nusantarafunds.com
Password: password
```

---

## 👥 User Roles

### 🌟 **Super Admin**
- Complete system access
- User management
- System configuration
- All module access

### 👔 **Manager**
- Inventory management
- Financial reports
- Employee management
- Operational oversight

### 💳 **Cashier**
- Order processing
- Payment handling
- Customer management
- Daily sales reporting

### 👤 **Owner**
- Financial overview
- Profit analysis
- Business reports
- Strategic decisions

---

## 📊 Modules Overview

### 📦 **Inventory System**
```
📦 Bahan Baku Management
├── Real-time Stock Tracking
├── Usage Monitoring  
├── Reconciliation System
├── Supplier Management
└── Purchase Order Processing

🔄 Stock Flow
Input → Usage → Audit → Reconciliation → Reports
```

### 💰 **Financial System**
```
💰 Financial Management
├── Income Tracking (Daily Revenue)
├── Expense Management (Cost Control)
├── Profit & Loss Analysis
├── Modal Investment Tracking
└── Profit Sharing System

📊 Reporting
Daily → Weekly → Monthly → Annual Reports
```

### 👥 **HR System**
```
👥 Human Resources
├── Employee Database
├── Attendance Tracking
├── Shift Scheduling
├── Payroll Processing
└── Performance Analytics

📅 Workflow
Hiring → Onboarding → Daily Operations → Payroll → Analytics
```

---

## 🔧 Development

### 🏗️ **Project Structure**
```
nusantarafunds/
├── app/
│   ├── Http/Controllers/          # Business logic
│   ├── Models/                     # Data models
│   ├── Http/Middleware/            # Request filtering
│   └── Providers/                  # Service providers
├── database/
│   ├── migrations/                 # Database schema
│   ├── seeders/                    # Sample data
│   └── factories/                  # Model factories
├── resources/
│   ├── views/                      # Blade templates
│   ├── css/                        # Stylesheets
│   └── js/                         # JavaScript files
├── routes/                         # API/Web routes
└── storage/                        # File storage
```

### 🧪 **Testing**
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter InventoryTest

# Generate coverage report
php artisan test --coverage
```

### 📝 **Code Standards**
- **PHP**: PSR-12 coding standards
- **JavaScript**: ESLint configuration
- **CSS**: BEM methodology
- **Git**: Conventional commits

### 🔄 **Deployment**
```bash
# Production deployment
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan storage:link
npm run build
```

---

## 📱 Screenshots

### 🏠 **Dashboard**
*(Coming Soon)*

### 📦 **Inventory Management**
*(Coming Soon)*

### 💰 **Financial Reports**
*(Coming Soon)*

---

## 🤝 Contributing

We welcome contributions! Please follow these steps:

### 🔄 **Development Workflow**
1. **Fork** the repository
2. **Create** a feature branch: `git checkout -b feature/amazing-feature`
3. **Commit** your changes: `git commit -m 'feat: add amazing feature'`
4. **Push** to the branch: `git push origin feature/amazing-feature`
5. **Open** a Pull Request

### 📝 **Guidelines**
- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation
- Use conventional commit messages
- Ensure all tests pass

### 🐛 **Bug Reports**
- Use the issue tracker
- Provide detailed reproduction steps
- Include environment details
- Add relevant screenshots

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

### 📜 **Copyright Notice**
```
Copyright (c) 2024 Dimas Adji Pratama

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:
...
```

---

## 🙏 Acknowledgments

### 🎯 **Special Thanks**
- **Laravel Team** - Excellent PHP framework
- **Bootstrap Team** - Beautiful UI components
- **Font Awesome** - Amazing icon library
- **Indonesian Restaurant Community** - For inspiration and feedback

### 🤝 **Contributors**
- **Dimas Adji Pratama** - Lead Developer
- **Restaurant Owners** - Beta testers and feedback providers

### 📚 **Resources**
- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap Documentation](https://getbootstrap.com/docs)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

## 📞 Contact

### 📧 **Get in Touch**
- **Email**: dimas.adji@example.com
- **GitHub**: [@Dimas-Adji](https://github.com/Dimas-Adji)
- **LinkedIn**: [Dimas Adji Pratama](https://linkedin.com/in/dimas-adji)

### 💬 **Support**
- 📋 [Documentation](https://github.com/Dimas-Adji/NusantaraFunds/wiki)
- 🐛 [Issue Tracker](https://github.com/Dimas-Adji/NusantaraFunds/issues)
- 💬 [Discussions](https://github.com/Dimas-Adji/NusantaraFunds/discussions)

---

<div align="center">

**⭐ Star this project if you find it helpful!**

Made with ❤️ for Indonesian Restaurants

[![Back to top](https://img.shields.io/badge/Back%20to%20Top-↑-blue?style=flat-square)](#nusantarafunds)

</div>
