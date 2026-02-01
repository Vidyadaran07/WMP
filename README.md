# WMP Creative Agency - Laravel Project

A comprehensive web application for WMP Creative Agency, a website designing and software development company.

## 🚀 Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL
- WAMP/XAMPP (for local development)

### Installation

1. **Database Configuration**
   ```bash
   # Edit .env file with your database credentials
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wmp_creative
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Run Migrations and Seed Data**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   This will create:
   - Admin user: `admin@wmp.com` / `password`
   - Staff user: `staff@wmp.com` / `password`
   - Demo data: clients, leads, projects, tickets, quotations, bills, services, products

3. **Install Frontend Dependencies**
   ```bash
   npm install
   npm run build
   ```

4. **Start Development Server**
   ```bash
   php artisan serve
   ```

## 📋 What Has Been Completed

### ✅ Database Structure
- Complete database schema with 20+ tables
- All migrations created and ready to run
- Models scaffolded for all entities

### ✅ Core Features Set Up
- User role management (Admin, Staff, User)
- Services & Packages structure
- Products & Packages structure
- Leads & Enquiries tracking
- Project management system
- Support ticket system
- Quotation & Bill management
- Payment integration (Razorpay ready)
- Marketing automation (Drip campaigns)
- System settings configuration

### ✅ Dependencies Installed
- Razorpay SDK
- Tailwind CSS 4.x
- Laravel Framework 12.x
- All required PHP packages

## 📝 Next Steps

See `PROJECT_SETUP.md` and `SETUP_INSTRUCTIONS.txt` for detailed implementation guide.

### Priority Tasks:
1. Configure database and run migrations
2. Build authentication system
3. Create admin dashboard (reference: [WowDash](https://laravel.wowdash.wowtheme7.com))
4. Create public frontend pages (reference: [Home Design](https://ng-harry.vercel.app/home/home-agency))
5. Implement Razorpay payment gateway
6. Set up Google integrations
7. Configure SMTP and WhatsApp API

## 🎨 Design References

- **Admin Dashboard**: https://laravel.wowdash.wowtheme7.com/?storefront=envato-elements
- **Frontend Home**: https://ng-harry.vercel.app/home/home-agency

## 📁 Project Structure

```
app/
├── Models/           # All models scaffolded
├── Http/Controllers/ # Controllers (to be created)
└── Providers/

database/
├── migrations/       # ✅ All migrations created
└── seeders/

resources/
├── views/           # Views (to be created)
├── css/             # Tailwind CSS
└── js/              # JavaScript

routes/
└── web.php          # Routes configuration
```

## 🔐 Key Features

### Admin Dashboard
- **Analytics Dashboard** with KPIs, charts, and date-range filters
- Services & Products management
- Staff & Department management
- Lead & Enquiry tracking
- Project assignment
- Support ticket management
- Payment gateway configuration
- Google integrations (Analytics, Search Console, Tag Manager)
- SEO settings
- Marketing automation

### Dashboard Features
- Real-time metrics: Total Leads, Active Projects, Open Tickets, Revenue, Pending Quotations, Active Staff
- Interactive charts: Leads Over Time, Revenue Trends, Quotation Status Distribution
- Date range filtering: Today, Last 7/30/90 days, or custom date ranges
- Role-based data scoping: Staff see only their assigned data
- Quick actions for common tasks

### User Dashboard
- View quotations and bills
- Track project status
- Support ticket management

### Public Website
- Home, About, Services, Products, Contact pages

## 💳 Payment Integration

Razorpay SDK is installed and ready. Configure credentials through admin dashboard.

## 📧 Marketing Automation

Drip campaign system supports:
- Email marketing
- WhatsApp integration
- Trigger-based campaigns
- Automated follow-ups

## 🤝 Contributing

This is a proprietary project for WMP Creative Agency.

## 📞 Support

For setup assistance, refer to:
- `PROJECT_SETUP.md` - Detailed documentation
- `SETUP_INSTRUCTIONS.txt` - Quick setup guide

---

**Status**: Database structure complete, ready for feature implementation
**Version**: 1.0.0
**Last Updated**: October 30, 2024
