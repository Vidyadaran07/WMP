# WMP Creative Agency - Complete Project Documentation

## Project Overview
This is a comprehensive Laravel-based web application for WMP Creative Agency, a website designing and software development company.

## Technology Stack
- **Backend**: Laravel 12.x
- **Frontend**: HTML, Tailwind CSS 4.x, JavaScript
- **Database**: MySQL
- **Payment Gateway**: Razorpay
- **Email**: SMTP Configuration
- **WhatsApp API**: Integration ready

## Database Schema

All database migrations have been created in the `database/migrations` directory. Here's what has been set up:

### Core Tables:
1. **users** - Main user table with role-based access (admin, staff, user)
2. **admins** - Admin-specific data
3. **departments** - Department management
4. **staff** - Staff information with department assignments
5. **services** - Company services
6. **service_packages** - Service pricing packages
7. **products** - Company products
8. **product_packages** - Product pricing packages
9. **leads** - Lead management
10. **enquiries** - Customer enquiries
11. **projects** - Project management
12. **project_assignments** - Project-staff assignments
13. **support_tickets** - Support ticket system
14. **quotations** - Quotation management
15. **bills** - Bill/invoice management
16. **razorpay_credentials** - Payment gateway settings
17. **system_settings** - System-wide settings
18. **payments** - Payment transactions
19. **drip_campaigns** - Marketing automation campaigns
20. **drip_campaign_emails** - Campaign email templates

## Installation Steps

### 1. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 2. Database Configuration
Edit `.env` file and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wmp_creative
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Run Migrations
```bash
php artisan migrate
```

### 4. Install Frontend Dependencies
```bash
npm install
npm run build
```

## Features Implementation Guide

### Admin Dashboard (Based on WowDash Template)
The admin dashboard needs to be built following the design from:
- Reference: https://laravel.wowdash.wowtheme7.com/?storefront=envato-elements

#### Admin Features to Implement:
1. Dashboard Analytics
2. Services & Packages Management
3. Products & Packages Management
4. Razorpay Credentials Configuration
5. Leads & Enquiries Management
6. Staff & Department Management
7. Project Management & Assignment
8. Support Ticket System
9. Quotation & Bill Management
10. Google Integrations (Search Console, Analytics, Tag Manager)
11. SEO Settings
12. SMTP Mail Configuration
13. WhatsApp API Configuration
14. Marketing Automation (Drip Campaigns)

### User Dashboard
Users should be able to:
1. View quotations
2. View bills
3. Track project status
4. Submit and track support tickets

### Frontend Pages
Home page design reference: https://ng-harry.vercel.app/home/home-agency

Pages to create:
1. Home Page
2. About Us
3. Services
4. Products
5. Contact Us

## API Integrations to Configure

### Razorpay Payment Gateway
```php
// Configuration in admin dashboard
- API Key ID
- API Key Secret
- Enable/Disable Gateway
```

### Google Services
```php
// Google Search Console
- Property ID
- Verification Token

// Google Analytics
- Measurement ID (G-XXXXXXXXXX)

// Google Tag Manager
- Container ID (GTM-XXXXXXX)
```

### SMTP Configuration
```php
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### WhatsApp Business API
```php
// Requires WhatsApp Business API setup
- API Token
- Phone Number ID
- Business Account ID
```

## Security Features
- Role-based access control (Admin, Staff, User)
- Authentication using Laravel's built-in auth
- Password encryption
- CSRF protection
- SQL injection prevention
- XSS protection

## Development Workflow

### 1. Create Controllers
```bash
php artisan make:controller Admin/DashboardController
php artisan make:controller Admin/ServiceController
php artisan make:controller Admin/LeadController
# ... etc for all features
```

### 2. Create Models (Already Started)
Models have been scaffolded. You need to add relationships and logic.

### 3. Create Views
Create Blade templates in `resources/views` directory:
- Admin views: `resources/views/admin/`
- User views: `resources/views/user/`
- Frontend views: `resources/views/frontend/`

### 4. Configure Routes
Add routes in `routes/web.php` or create separate route files.

## Marketing Automation
The drip campaign system is designed to:
- Send automated emails based on triggers (lead created, enquiry created, user registered)
- Support both email and WhatsApp channels
- Configure delay between emails
- Track campaign performance

## Next Steps

1. **Complete Models**: Add relationships and business logic to all models
2. **Create Controllers**: Build controllers for all features
3. **Build Views**: Create Blade templates for all pages
4. **Implement Frontend**: Design and build public-facing pages
5. **Configure Integrations**: Set up Razorpay, Google services, SMTP, WhatsApp
6. **Add Authentication**: Implement login/logout for admin, staff, and users
7. **Build Dashboards**: Create admin and user dashboards
8. **Testing**: Write tests for critical functionality
9. **Deployment**: Configure for production deployment

## Project Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── User/
│   │   └── Frontend/
│   └── Middleware/
├── Models/
│   ├── Admin.php
│   ├── Department.php
│   ├── Staff.php
│   ├── Service.php
│   ├── ServicePackage.php
│   ├── Product.php
│   ├── ProductPackage.php
│   ├── Lead.php
│   ├── Enquiry.php
│   ├── Project.php
│   ├── SupportTicket.php
│   ├── Quotation.php
│   ├── Bill.php
│   └── Payment.php
└── Services/

resources/
├── views/
│   ├── admin/
│   ├── user/
│   ├── frontend/
│   └── layouts/
├── css/
└── js/

routes/
├── web.php
├── admin.php (to be created)
└── api.php

database/
├── migrations/
└── seeders/
```

## License
This project is proprietary to WMP Creative Agency.

## Support
For technical support, contact the development team.

