# Jessal Opticals - Optical Store Management System

![version](https://img.shields.io/badge/version-1.0.0-blue.svg) 
![license](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.1+-purple.svg)

A comprehensive optical store management system built with Laravel, designed to streamline operations for optical retail businesses. This system provides complete inventory management, order processing, customer management, and reporting capabilities.

## Features

### 🏪 **Store Management**
- **Product Management**: Complete inventory control with categories, specifications, and stock tracking
- **Order Processing**: End-to-end order management from creation to fulfillment
- **Customer Management**: Customer profiles and order history tracking
- **Vendor Management**: Supplier information and purchase order tracking

### 👥 **User Management**
- **Role-Based Access Control**: Admin, Salesperson, and Member roles with specific permissions
- **User Authentication**: Secure login, registration, and password reset functionality
- **Profile Management**: User profile editing and settings

### 📊 **Inventory & Sales**
- **Stock Management**: Real-time stock tracking with low stock notifications
- **Purchase Orders**: Automated purchase order generation and vendor management
- **Product Categories**: Organized product catalog with detailed specifications
- **Price Management**: Flexible pricing with discount capabilities

### 📈 **Reporting & Analytics**
- **Sales Reports**: Comprehensive sales analytics and performance metrics
- **Stock Reports**: Inventory status and stock movement tracking
- **Order Reports**: Order status and fulfillment analytics

### 🔍 **Advanced Features**
- **Product Comparison**: Side-by-side product comparison tool
- **Image Management**: Product image handling with primary image designation
- **Search & Filter**: Advanced product search and filtering capabilities
- **Notifications**: Automated low stock alerts and system notifications

## Technology Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates with Bootstrap 5
- **Authentication**: Laravel's built-in authentication system
- **File Storage**: Laravel's file system abstraction

## Prerequisites

Before you begin, ensure you have the following installed:
- PHP 8.1 or higher
- Composer
- MySQL/PostgreSQL
- Apache/Nginx web server
- Node.js and NPM (for asset compilation)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd jessal-opticals
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Edit `.env` file and update database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jessal_opticals
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Create storage link**
   ```bash
   php artisan storage:link
   ```

7. **Install and compile frontend assets**
   ```bash
   npm install
   npm run dev
   ```

## Default Login Credentials

After running the seeders, you can login with:

- **Admin User**:
  - Email: `admin@jessalopticals.com`
  - Password: `password`

- **Salesperson User**:
  - Email: `sales@jessalopticals.com`
  - Password: `password`

## User Roles & Permissions

### Admin
- Full system access
- User management (create, edit, delete users)
- System settings and configuration
- All reporting and analytics

### Salesperson
- Product management
- Order processing
- Customer management
- Basic reporting access

### Member
- View products and orders
- Limited system access
- Read-only permissions

## Key Features Explained

### Product Management
The system allows you to:
- Add products with detailed specifications
- Manage product categories
- Track stock levels with automatic low stock alerts
- Upload and manage product images
- Set pricing and discounts

### Order Processing
Complete order workflow:
- Create new orders with customer details
- Add multiple products to orders
- Apply discounts and calculate totals
- Track order status (pending, processing, completed)
- Manage payment status

### Inventory Control
- Real-time stock tracking
- Automatic low stock notifications
- Purchase order management
- Vendor relationship tracking
- Stock movement history

### Reporting System
- Sales performance analytics
- Inventory status reports
- Order fulfillment tracking
- Customer purchase history
- Revenue and profit analysis

## File Structure

```
app/
├── Console/
│   └── Commands/
│       └── SendLowStockNotifications.php
├── Http/
│   ├── Controllers/
│   │   ├── CategoryController.php
│   │   ├── ComparisonController.php
│   │   ├── DashboardController.php
│   │   ├── OrderController.php
│   │   ├── ProductController.php
│   │   ├── PurchaseController.php
│   │   ├── ReportController.php
│   │   ├── UserManagementController.php
│   │   └── VendorController.php
│   └── Middleware/
├── Models/
│   ├── Category.php
│   ├── Order.php
│   ├── Product.php
│   ├── Purchase.php
│   ├── User.php
│   └── Vendor.php
└── Mail/
    ├── HelpRequest.php
    └── LowStockNotification.php

database/
├── migrations/
└── seeders/

resources/
└── views/
    ├── categories/
    ├── orders/
    ├── products/
    ├── reports/
    └── user-management/
```

## API Endpoints

The system provides RESTful API endpoints for:
- Product management (`/api/products`)
- Order processing (`/api/orders`)
- User management (`/api/users`)
- Category management (`/api/categories`)
- Reporting (`/api/reports`)

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions:
- Create an issue in the GitHub repository
- Contact the development team
- Check the documentation in the `/docs` folder

## Changelog

### Version 1.0.0
- Initial release
- Complete optical store management system
- User authentication and role management
- Product and inventory management
- Order processing system
- Reporting and analytics
- Vendor management
- Product comparison tool

---

**Jessal Opticals** - Streamlining optical retail operations with modern technology.
