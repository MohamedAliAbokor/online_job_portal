# Job Portal - Installation Checklist

Use this checklist to ensure successful installation and configuration.

## Pre-Installation
- [ ] PHP 7.4+ installed and running
- [ ] MySQL 5.7+ installed and running
- [ ] Web server (Apache/Nginx) installed
- [ ] Web browser available for testing
- [ ] All project files downloaded/extracted

## Step 1: Database Setup
- [ ] MySQL server is running
- [ ] Create new database named `job_portal`
- [ ] Import `database.sql` file
- [ ] Verify all 8 tables are created:
  - [ ] users
  - [ ] jobs
  - [ ] job_applications
  - [ ] saved_jobs
  - [ ] employer_details
  - [ ] jobseeker_profiles
  - [ ] messages
  - [ ] audit_logs

### Command to verify:
```
SHOW TABLES; (should list 8 tables)
```

## Step 2: Project File Setup
- [ ] Copy project folder to web server root
  - [ ] Windows XAMPP: `C:\xampp\htdocs\job_portal`
  - [ ] Linux: `/var/www/html/job_portal`
  - [ ] Mac: `/Library/WebServer/Documents/job_portal`
- [ ] Verify all folders created:
  - [ ] /api
  - [ ] /config
  - [ ] /css
  - [ ] /js
  - [ ] /uploads
  - [ ] /images
- [ ] Verify all main PHP files present:
  - [ ] index.php
  - [ ] login.php
  - [ ] register.php
  - [ ] jobs.php
  - [ ] job-details.php
  - [ ] post-job.php
  - [ ] my-applications.php
  - [ ] saved-jobs.php
  - [ ] profile.php
  - [ ] employer-dashboard.php
  - [ ] logout.php

## Step 3: Configuration
- [ ] Edit `config/db.php`
  - [ ] Set `DB_HOST` (usually 'localhost')
  - [ ] Set `DB_USER` (usually 'root')
  - [ ] Set `DB_PASS` (your MySQL password)
  - [ ] Set `DB_NAME` (should be 'job_portal')
- [ ] Verify database credentials:
  - [ ] Host is accessible
  - [ ] Username has correct password
  - [ ] User has privileges to selected database

## Step 4: File Permissions
- [ ] Set uploads folder writable
  - [ ] Windows: Check folder properties
  - [ ] Linux/Mac: `chmod 755 uploads`
- [ ] Verify web server can write to uploads folder
- [ ] Check file ownership (if necessary)

## Step 5: Testing Database Connection
- [ ] Run `setup.php` in browser
  - URL: `http://localhost/job_portal/setup.php`
- [ ] Verify connection successful message
- [ ] Verify all tables detected
- [ ] Verify uploads folder writable
- [ ] Check row counts for empty database

## Step 6: Web Server Configuration
- [ ] Apache mod_rewrite enabled (if using .htaccess)
- [ ] PHP error_reporting configured
- [ ] Upload limits configured in php.ini:
  - [ ] `upload_max_filesize = 10M`
  - [ ] `post_max_size = 10M`
  - [ ] `max_execution_time = 300`
- [ ] Session configuration verified

## Step 7: Application Testing
- [ ] Access home page: `http://localhost/job_portal/`
- [ ] Verify all content loads
- [ ] Check that Bootstrap styling appears correct
- [ ] Verify navigation bar displays
- [ ] Verify footer displays
- [ ] Confirm no 404 errors

## Step 8: Registration Testing
- [ ] Click "Register" button
- [ ] Test job seeker registration
  - [ ] Fill form with valid data
  - [ ] Create account successfully
  - [ ] Verify redirect to profile
  - [ ] Update profile information
- [ ] Logout and test employer registration
  - [ ] Fill form with valid employer data
  - [ ] Create account successfully
  - [ ] Verify redirect to profile
  - [ ] Add company information

## Step 9: Login Testing
- [ ] Test job seeker login
  - [ ] Use registered credentials
  - [ ] Login successful
  - [ ] Session created
  - [ ] Profile accessible
- [ ] Logout successfully
- [ ] Test employer login
  - [ ] Use registered credentials
  - [ ] Login successful
  - [ ] Dashboard accessible

## Step 10: Job Posting Testing (Employer)
- [ ] Login as employer
- [ ] Click "Post a Job"
- [ ] Fill job form completely
  - [ ] Job title entered
  - [ ] Description provided
  - [ ] Job type selected
  - [ ] Location entered
  - [ ] Salary range added (optional)
- [ ] Submit job successfully
- [ ] Verify job appears in database

## Step 11: Job Search Testing (Job Seeker)
- [ ] Login as job seeker
- [ ] Go to "Browse Jobs"
- [ ] Verify jobs displayed
- [ ] Test search functionality
  - [ ] Search by keyword
  - [ ] Results appear correctly
- [ ] Test filters
  - [ ] Filter by job type
  - [ ] Filter by experience level
  - [ ] Filters work correctly
- [ ] Verify pagination works

## Step 12: Job Application Testing
- [ ] View job details (job seeker)
- [ ] Click "Apply Now"
- [ ] Fill application form
  - [ ] Cover letter entered
  - [ ] Resume uploaded (optional)
- [ ] Submit application
- [ ] Verify application saved
- [ ] Check "My Applications"
  - [ ] Application appears
  - [ ] Status shows "pending"

## Step 13: Save Jobs Testing
- [ ] View job details
- [ ] Click "Save Job"
- [ ] Verify job saved
- [ ] Check "Saved Jobs"
  - [ ] Job appears in list
  - [ ] Can remove from saved
  - [ ] Update reflects immediately

## Step 14: Employer Dashboard Testing
- [ ] Login as employer
- [ ] Go to Dashboard
- [ ] Verify statistics display
  - [ ] Total jobs count
  - [ ] Active jobs count
  - [ ] Applications count
  - [ ] Shortlisted count
- [ ] Verify recent jobs widget
- [ ] Verify applications widget
- [ ] Click on application (review functionality)

## Step 15: Application Status Updates
- [ ] Employer views application
- [ ] Update status to "reviewed"
- [ ] Verify status changed
- [ ] Try other statuses:
  - [ ] "shortlisted"
  - [ ] "accepted"
  - [ ] "rejected"
- [ ] Job seeker views updated status

## Step 16: Profile Management Testing
- [ ] Login as job seeker
- [ ] Update profile information
  - [ ] Upload profile picture
  - [ ] Update skills
  - [ ] Update experience
  - [ ] Update education
- [ ] Verify changes saved
- [ ] Login as employer
- [ ] Update company profile
  - [ ] Update company info
  - [ ] Upload logo
  - [ ] Verify changes saved

## Step 17: File Upload Testing
- [ ] Test resume upload
  - [ ] Try valid file (PDF, DOC, DOCX)
  - [ ] Verify file uploaded
  - [ ] Verify file accessible
- [ ] Test profile image upload
  - [ ] Try valid image (JPG, PNG, GIF)
  - [ ] Verify image displays
- [ ] Test company logo upload
  - [ ] Verify logo displays in profile

## Step 18: Security Testing
- [ ] Test SQL injection prevention
  - [ ] Try SQL in search box
  - [ ] Verify handled safely
- [ ] Test unauthorized access
  - [ ] Try accessing employer page as jobseeker
  - [ ] Verify redirect to login
- [ ] Test session security
  - [ ] Logout and refresh
  - [ ] Verify logged out

## Step 19: Responsive Design Testing
- [ ] Test on mobile (375px width)
  - [ ] Navigation works
  - [ ] Layout responsive
  - [ ] Forms usable
- [ ] Test on tablet (768px width)
  - [ ] Layout correct
  - [ ] All features accessible
- [ ] Test on desktop (1200px width)
  - [ ] Optimal layout
  - [ ] All elements visible

## Step 20: Browser Compatibility
- [ ] Test in Chrome
- [ ] Test in Firefox
- [ ] Test in Safari
- [ ] Test in Edge
- [ ] Verify all features work

## Step 21: Performance Check
- [ ] Page load time acceptable
- [ ] Search results load quickly
- [ ] Job listing loads smoothly
- [ ] Profile updates instantly
- [ ] No console errors

## Step 22: Documentation Review
- [ ] Read README.md
- [ ] Read QUICKSTART.md
- [ ] Read PROJECT_SUMMARY.md
- [ ] Understand project structure
- [ ] Know how to troubleshoot

## Step 23: Backup Configuration
- [ ] Know how to backup database
  - [ ] Windows: Using phpMyAdmin
  - [ ] Linux: Using mysqldump
- [ ] Create first database backup
- [ ] Store backup safely

## Step 24: Production Readiness
- [ ] Change database password
- [ ] Update config credentials
- [ ] Disable PHP errors display (production)
- [ ] Set appropriate file permissions
- [ ] Configure firewall rules
- [ ] Enable HTTPS (optional but recommended)

## Final Verification
- [ ] All 8 database tables present
- [ ] All 20+ PHP files present
- [ ] Config file properly set
- [ ] Uploads folder writable
- [ ] Home page loads
- [ ] Registration works
- [ ] Login works
- [ ] Job posting works
- [ ] Job searching works
- [ ] Applications work
- [ ] No error messages
- [ ] All links functional
- [ ] Responsive design works

## Post-Installation

### Keep Handy
- [ ] Database password (secured)
- [ ] Server credentials
- [ ] Backup schedule
- [ ] Support contacts

### Regular Maintenance
- [ ] Weekly backups
- [ ] Monitor error logs
- [ ] Check server resources
- [ ] Update if security issues found
- [ ] Clean old uploads

### Documentation to Keep
- [ ] README.md (for reference)
- [ ] Database schema (backup copy)
- [ ] Configuration details
- [ ] Customization notes

## Troubleshooting Checklist

If you encounter issues:
- [ ] Check config/db.php settings
- [ ] Verify database is running
- [ ] Check folder permissions
- [ ] Review PHP error logs
- [ ] Test database connection with setup.php
- [ ] Check browser console for JavaScript errors
- [ ] Clear browser cache
- [ ] Try different browser
- [ ] Check file ownership
- [ ] Review README troubleshooting section

## Success!

Once all items are checked, your Job Portal is ready for:
✓ Testing and development
✓ User training
✓ Production deployment
✓ Customization
✓ Feature additions

---

**Installation Date**: _______________
**Installer Name**: ___________________
**Notes/Issues**: 

_________________________________
_________________________________
_________________________________

**Status**: ☐ Complete & Tested
