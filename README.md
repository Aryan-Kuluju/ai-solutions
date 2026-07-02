# AI-Solutions Website - XAMPP Setup Guide

## Overview
This is a complete PHP/MySQL website for AI-Solutions business with:
- Public website (Home, About, Services, Feedback, Articles, Events, Gallery, Contact)
- AI Chatbot integration
- Admin panel with full CRUD operations

## Requirements
- **XAMPP** (Apache + MySQL + PHP)
- **phpMyAdmin** (included with XAMPP)
- **Web Browser** (Chrome, Firefox, Edge, etc.)

## Installation Steps

### 1. Install XAMPP
1. Download XAMPP from: https://www.apachefriends.org/
2. Run the installer
3. Install to default location (C:\xampp on Windows or /Applications/XAMPP on Mac)
4. Select Apache and MySQL components
5. Complete installation

### 2. Start XAMPP Servers
1. Open XAMPP Control Panel
2. Click "Start" for **Apache**
3. Click "Start" for **MySQL**
4. Both should show green status

### 3. Copy Files to htdocs
1. Copy the entire `php-website` folder to:
   - **Windows:** `C:\xampp\htdocs\`
   - **Mac:** `/Applications/XAMPP/htdocs/`
   - **Linux:** `/opt/lampp/htdocs/`

2. Rename to `ai-solutions` (optional):
   ```
   C:\xampp\htdocs\ai-solutions\
   ```

### 4. Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Click "Choose File"
4. Select `install/database.sql` from the project folder
5. Click "Go" or "Import"

This will create:
- Database: `ai_solutions`
- All required tables
- Sample data (services, articles, events, gallery, feedback)
- Default admin account

### 5. Configure Database Connection
Open `includes/config.php` and verify settings:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_solutions');
define('DB_USER', 'root');      // Default XAMPP username
define('DB_PASS', '');          // Default XAMPP password (empty)
```

If you set a MySQL password in XAMPP, update `DB_PASS` accordingly.

### 6. Access the Website
- **Public Website:** `http://localhost/ai-solutions/`
- **Admin Panel:** `http://localhost/ai-solutions/admin/`

### 7. Admin Login
- **Email:** admin@ai-solutions.com
- **Password:** admin123

**IMPORTANT:** Change the admin password after first login!

## File Structure

```
php-website/
├── index.php              # Homepage
├── about.php              # About page
├── services.php           # Services page
├── feedback.php           # Feedback page
├── articles.php           # Articles list
├── article.php            # Single article
├── events.php             # Events timeline
├── gallery.php            # Photo gallery
├── contact.php            # Contact form
│
├── includes/
│   ├── config.php         # Database configuration
│   ├── auth.php           # Authentication classes
│   ├── header.php         # Site header
│   ├── footer.php         # Site footer
│   └── chatbot.php        # Chatbot widget
│
├── admin/
│   ├── index.php          # Dashboard
│   ├── login.php          # Admin login
│   ├── logout.php         # Logout
│   ├── inquiries.php      # Manage inquiries
│   ├── feedback-manage.php # Manage feedback
│   ├── articles-manage.php # Manage articles
│   ├── events-manage.php  # Manage events
│   ├── gallery-manage.php # Manage gallery
│   ├── services-manage.php # Manage services
│   ├── settings.php       # Site settings
│   ├── admin.css          # Admin styles
│   ├── admin.js           # Admin scripts
│   └── sidebar.php        # Admin navigation
│
├── assets/
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── main.js        # Main JavaScript
│   └── images/            # Image files
│
└── install/
    └── database.sql      # Database setup script
```

## Features

### Public Website
- Responsive design (mobile-friendly)
- Modern UI with animations
- Contact form with database storage
- Customer feedback system
- Articles/Blog section
- Events timeline
- Photo gallery with lightbox
- AI Chatbot (basic)

### Admin Panel
- Secure login system
- Dashboard with analytics
- Inquiry management
- Feedback moderation
- Article management (create, edit, delete)
- Event management
- Gallery management
- Service management
- Site settings

## Troubleshooting

### "Database Connection Failed"
1. Verify XAMPP MySQL is running
2. Check database credentials in `config.php`
3. Ensure database was imported correctly

### "404 Not Found" Errors
1. Verify files are in correct htdocs location
2. Check URL path matches your folder name

### Images Not Loading
1. The website uses external Pexels images by default
2. For local images, upload to `assets/images/` folder

### Chatbot Not Working
1. Ensure JavaScript is enabled
2. Check browser console for errors

## Customization

### Change Site Name
1. Login to Admin Panel
2. Go to Settings
3. Update site name and tagline

### Add Custom Content
Use the Admin Panel to:
- Create new articles
- Add upcoming events
- Upload gallery images
- Manage services

### Change Colors
Edit `assets/css/style.css` and modify the CSS variables:

```css
:root {
    --primary-600: #2563eb;  /* Main blue color */
    --accent-600: #059669;   /* Accent green */
}
```

## Security Notes

1. **Change default password** immediately after setup
2. Database password should not be empty in production
3. Restrict admin folder access in production
4. Keep backups of your database

## Support

For issues or questions:
- Check XAMPP error logs in `xampp/apache/logs/error.log`
- Enable PHP error reporting for debugging
- Verify database connection settings

## Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Server:** Apache (XAMPP)
- **Tools:** phpMyAdmin, VS Code

---
Built for educational purposes. Feel free to modify and extend.
