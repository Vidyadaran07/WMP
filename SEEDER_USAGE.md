# Database Seeders Usage Guide

## Running Seeders

### Seed Demo Data
```bash
php artisan db:seed --class=DemoDataSeeder
```

This will create:
- 1 Admin user (admin@wmp.com / password)
- 1 Staff user (staff@wmp.com / password)
- 10 Client users
- 10 Projects (with tasks and files)
- 15 Quotations
- 10 Bills
- 15 Leads
- 10 Support Tickets
- Sample Messages
- Sample Notifications
- Email Templates
- WhatsApp Templates
- 1 Drip Campaign
- 20 Subscribers

### Seed Only Projects
```bash
php artisan db:seed --class=ProjectSeeder
```

### Fresh Migration with Demo Data
```bash
php artisan migrate:fresh --seed --seeder=DemoDataSeeder
```

**Warning:** This will drop all existing tables and recreate them with demo data.

---

## Demo Login Credentials

After seeding:

- **Admin:** admin@wmp.com / password
- **Staff:** staff@wmp.com / password
- **Clients:** Any generated client email / password (check database)

---

## Production Notes

⚠️ **DO NOT run seeders in production!** They are for development/testing only.

To disable seeders:
1. Comment out seeder calls in `DatabaseSeeder.php`
2. Or simply don't run `php artisan db:seed` in production

---

## Customizing Demo Data

Edit `database/seeders/DemoDataSeeder.php` to:
- Change number of records
- Modify default values
- Add more sample data
- Customize template content

