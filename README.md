# Bulk Email System - Laravel

A complete bulk email system built with Laravel for sending **New Arrival** and **Sales/Discount** campaign emails to subscribers.

## Features

- **Dashboard** — Overview of subscribers, campaigns, and quick actions
- **Subscriber Management** — Add, edit, delete, activate/deactivate subscribers
- **CSV Import** — Bulk import subscribers from CSV files
- **Campaign Management** — Create, edit, and manage email campaigns
- **Two Campaign Types:**
  - **New Arrival** — Announce new products
  - **Sale** — Promote sales and discounts
- **Queue-Based Bulk Sending** — Emails are sent via Laravel queues (non-blocking)
- **Sending Logs** — Track sent/failed emails per campaign
- **Professional Email Templates** — Beautiful HTML email templates
- **Progress Tracking** — Real-time progress bar for campaigns

## Requirements

- PHP 8.2+
- Composer
- SQLite / MySQL / PostgreSQL

## Installation

```bash
# Clone the repository
git clone <repo-url>
cd bulk-email-system

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database
touch database/database.sqlite

# Run migrations
php artisan migrate

# (Optional) Seed sample data
php artisan db:seed

# Start the development server
php artisan serve
```

## Email Configuration

Update your `.env` file with your email provider settings:

```env
# For Mailtrap (Testing)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

# For Gmail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls

# For Mailgun
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain
MAILGUN_SECRET=your-api-key
```

## Queue Setup

For production, use a queue driver like Redis or database:

```env
QUEUE_CONNECTION=database
```

Then run the queue worker:

```bash
php artisan queue:work
```

For development/testing, you can use the `sync` driver (default) which sends emails immediately.

## Usage

1. **Add Subscribers** — Go to Subscribers page and add individually or import via CSV
2. **Create Campaign** — Go to Campaigns and create a new campaign (New Arrival or Sale type)
3. **Write Content** — Add your email subject and content (supports HTML)
4. **Send Campaign** — Click "Send" to dispatch emails to all active subscribers
5. **Track Progress** — View campaign details to see sending progress and logs

## CSV Import Format

```csv
name,email
Ahmed Khan,ahmed@example.com
Sara Ali,sara@example.com
```

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CampaignController.php    # Campaign CRUD + sending
│   └── SubscriberController.php  # Subscriber CRUD + import
├── Jobs/
│   └── SendBulkEmailJob.php      # Queue job for sending emails
├── Mail/
│   ├── NewArrivalMail.php        # New Arrival mailable
│   └── SaleMail.php              # Sale mailable
└── Models/
    ├── Campaign.php
    ├── CampaignLog.php
    └── Subscriber.php

resources/views/
├── campaigns/                    # Campaign views
├── emails/                       # Email templates
│   ├── new-arrival.blade.php
│   └── sale.blade.php
├── layouts/
│   └── app.blade.php            # Main layout
├── subscribers/                  # Subscriber views
└── dashboard.blade.php          # Dashboard view
```

## License

MIT License
