# Job Portal - Quick Start Guide

## Prerequisites
- PHP 7.4+ installed
- MySQL 5.7+ installed
- Apache or Nginx web server
- Composer (optional, for future enhancements)

## Windows XAMPP Setup (Recommended for Beginners)

### 1. Install XAMPP
- Download from https://www.apachefriends.org/
- Install with Apache, MySQL, and PHP options
- Start Apache and MySQL from XAMPP Control Panel

### 2. Create Database
```
Open Browser → http://localhost/phpmyadmin
Click "New"
Database name: job_portal
Click "Create"
Click "Import" → Select database.sql → Click "Go"
```

### 3. Copy Project Files
```
Copy job_portal folder to: C:\xampp\htdocs\
```

### 4. Access Application
```
Open Browser → http://localhost/job_portal/
```

## Linux/Mac Setup

### 1. Clone/Extract Project
```bash
cd /var/www/html
# If using git
git clone <repository-url> job_portal
# Or extract ZIP file
unzip job_portal.zip
cd job_portal
```

### 2. Set Permissions
```bash
chmod 755 uploads
chmod 644 config/db.php
```

### 3. Create Database
```bash
mysql -u root -p

CREATE DATABASE job_portal;
USE job_portal;
SOURCE database.sql;
```

### 4. Configure Database (config/db.php)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'job_portal');
```

### 5. Start Server
```bash
php -S localhost:8000
# Visit: http://localhost:8000/
```

## Docker Setup (Optional)

Create a Dockerfile in project root:

```dockerfile
FROM php:7.4-apache
RUN docker-php-ext-install mysqli
RUN a2enmod rewrite
COPY . /var/www/html/
WORKDIR /var/www/html
EXPOSE 80
```

Build and run:
```bash
docker build -t job-portal .
docker run -p 80:80 job-portal
```

## Testing the System

### Test Account Creation

1. **Create Job Seeker Account**
   - Go to Register page
   - Select "Job Seeker"
   - Fill email: jobseeker@test.com, password: test1234
   - Complete profile with skills

2. **Create Employer Account**
   - Go to Register page
   - Select "Employer"
   - Fill email: employer@test.com, password: test1234
   - Complete company profile

### Test Features

1. **Post a Job (Employer)**
   - Login as employer
   - Click "Post a Job"
   - Fill job details
   - Submit

2. **Search & Apply (Job Seeker)**
   - Login as job seeker
   - Go to "Browse Jobs"
   - Find and click job
   - Click "Apply Now"
   - Submit application

3. **Review Applications (Employer)**
   - Go to Dashboard
   - View latest applications
   - Update status

## Common Issues

### MySQL Connection Error
```
Error: Connection failed
Solution: Check credentials in config/db.php
```

### File Upload Error
```
Error: Failed to upload image
Solution: Check uploads folder permissions (chmod 755)
```

### Blank Page
```
Error: White screen
Solution: Check PHP error logs, enable PHP error display
```

### 404 Not Found
```
Error: Page not found
Solution: Check file paths, ensure .htaccess is in place
```

## Performance Tips

1. **Database Optimization**
   - Add indexes for frequently searched columns
   - Use prepared statements

2. **Frontend Optimization**
   - Minify CSS/JS for production
   - Optimize image sizes
   - Use CDN for Bootstrap/Icons

3. **Server Configuration**
   - Increase upload_max_filesize in php.ini
   - Optimize MySQL settings
   - Enable gzip compression

## Security Checklist

- [ ] Change default database password
- [ ] Set proper folder permissions (755 for dirs, 644 for files)
- [ ] Disable directory listing
- [ ] Use HTTPS in production
- [ ] Implement CSRF tokens
- [ ] Validate all user inputs
- [ ] Regular database backups

## Next Steps

1. Customize the branding/colors in css/style.css
2. Add your company information
3. Configure email notifications (optional)
4. Set up SSL certificate for HTTPS
5. Deploy to production server

## File Upload Locations

- User profiles: `/uploads/profile_[user_id].jpg`
- Resumes: `/uploads/resume_[user_id]_[timestamp].pdf`
- Company logos: `/uploads/company_[user_id].png`

## Backup Database

```bash
# Windows (Command Prompt)
mysqldump -u root -p job_portal > backup.sql

# Linux/Mac (Terminal)
mysqldump -u root -p job_portal > backup_$(date +%Y%m%d).sql
```

## Restore Database

```bash
mysql -u root -p job_portal < backup.sql
```

## Getting Help

Check README.md for detailed documentation and troubleshooting guide.

---

**Happy coding! 🚀**
