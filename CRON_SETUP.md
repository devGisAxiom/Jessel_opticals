# Low Stock Notifications - Cron Job Setup

## Overview
The Jessal Opticals system includes an automated low stock notification system that sends email alerts when products fall below a configured threshold.

## Features
- **Configurable Threshold**: Set the stock level that triggers notifications (default: 10 items)
- **Configurable Email**: Set the email address to receive notifications
- **Enable/Disable**: Toggle notifications on/off
- **Frequency Control**: Choose between daily or weekly notifications
- **Professional Email Template**: Beautiful HTML email with product details

## Setup Instructions

### 1. Configure Settings
1. Log in as an admin user
2. Navigate to **Settings** in the sidebar
3. Configure the following settings:
   - **Notification Email**: Email address to receive alerts
   - **Low Stock Threshold**: Stock level that triggers notifications (default: 10)
   - **Enable Low Stock Notifications**: Toggle on/off
   - **Notification Frequency**: Daily or Weekly

### 2. Set Up Cron Job

#### For Linux/Unix Systems:
Add the following line to your crontab:

```bash
# Edit crontab
crontab -e

# Add this line for daily notifications at 9:00 AM
0 9 * * * cd /path/to/your/optics/project && php artisan notifications:low-stock >> /dev/null 2>&1

# Or for weekly notifications (every Monday at 9:00 AM)
0 9 * * 1 cd /path/to/your/optics/project && php artisan notifications:low-stock >> /dev/null 2>&1
```

#### For Windows Task Scheduler:
1. Open Task Scheduler
2. Create a new Basic Task
3. Set the trigger (daily/weekly as needed)
4. Set the action to run a program:
   - Program: `php`
   - Arguments: `artisan notifications:low-stock`
   - Start in: `C:\path\to\your\optics\project`

#### For Shared Hosting (cPanel):
1. Log in to cPanel
2. Go to **Cron Jobs**
3. Add a new cron job:
   - Common Settings: Daily (or Weekly)
   - Command: `cd /home/username/public_html && php artisan notifications:low-stock`

### 3. Email Configuration
Ensure your Laravel email configuration is properly set up in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@jessalopticals.com
MAIL_FROM_NAME="Jessal Opticals"
```

### 4. Test the Command
You can manually test the notification system:

```bash
php artisan notifications:low-stock
```

This will:
- Check if notifications are enabled
- Find products below the threshold
- Send an email notification
- Log the action

## Email Template Features
The notification email includes:
- **Product List**: All products below threshold
- **Stock Levels**: Current stock for each product
- **Status Indicators**: Visual badges for stock status
- **Action Button**: Direct link to products page
- **Recommendations**: Suggested actions to take

## Troubleshooting

### Command Not Working
1. Check if the command exists: `php artisan list | grep notifications`
2. Verify settings are configured in the database
3. Check email configuration in `.env`

### Emails Not Sending
1. Verify SMTP settings in `.env`
2. Check server logs for email errors
3. Test email configuration: `php artisan tinker --execute="Mail::raw('Test', function(\$m) { \$m->to('test@example.com')->subject('Test'); });"`

### Cron Job Not Running
1. Verify cron service is running: `systemctl status cron`
2. Check cron logs: `tail -f /var/log/cron`
3. Test the command manually first

## Security Notes
- The cron job should run under a user with appropriate permissions
- Email credentials should be kept secure
- Consider using environment-specific settings for different deployments

## Support
For issues with the notification system, check the Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

