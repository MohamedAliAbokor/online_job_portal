# Job Portal Management System

A complete online job portal management system built with PHP, HTML, CSS, JavaScript, and Bootstrap. This system allows job seekers to find and apply for jobs, and employers to post job listings and manage applications.

## Features

### Job Seeker Features
- **User Registration & Login**: Secure authentication system
- **Browse Jobs**: Search and filter jobs by title, location, job type, and experience level
- **Job Details**: View detailed job information including salary, requirements, and skills
- **Apply for Jobs**: Submit applications with cover letter and resume
- **Saved Jobs**: Save favorite jobs for later
- **My Applications**: Track all submitted applications and their status
- **Profile Management**: Update personal information, skills, and experience
- **Resume Upload**: Upload and manage resumes

### Employer Features
- **Company Registration**: Create employer account with company details
- **Post Jobs**: Create and publish new job listings
- **Job Management**: Edit, publish, or close job postings
- **Application Management**: Review and manage job applications
- **Application Status**: Update application status (pending, reviewed, shortlisted, accepted, rejected)
- **Dashboard**: View statistics and recent applications
- **Company Profile**: Manage company information and branding

### General Features
- **Responsive Design**: Mobile-friendly interface using Bootstrap
- **Advanced Search**: Full-text search with filtering options
- **Pagination**: Browse jobs with pagination
- **User Dashboard**: Personalized dashboard for each user type
- **Security**: Password hashing and SQL injection prevention
- **Session Management**: Secure session handling

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx Web Server
- Modern web browser

## Installation

### Step 1: Setup Database

1. Create a new MySQL database:
```sql
CREATE DATABASE job_portal;
```

2. Import the database schema:
   - Open phpMyAdmin or MySQL command line
   - Select the `job_portal` database
   - Import the `database.sql` file

Alternatively, run the SQL commands from `database.sql` directly in MySQL.

### Step 2: Configure Database Connection

1. Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');      // Your MySQL host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'job_portal');    // Database name
```

### Step 3: Create Upload Directory

Create an `uploads` folder in the project root with proper permissions:
```
mkdir uploads
chmod 755 uploads
```

### Step 4: Copy Project Files

Copy all project files to your web server directory:
- For Apache: `/var/www/html/job_portal/`
- For Windows XAMPP: `C:/xampp/htdocs/job_portal/`

### Step 5: Access the Application

Open your browser and navigate to:
```
http://localhost/job_portal/
```

## Project Structure

```
job_portal/
├── api/                          # AJAX API endpoints
│   ├── delete-application.php
│   ├── get-notifications.php
│   ├── mark-notification-read.php
│   ├── remove-saved-job.php
│   ├── save-job.php
│   ├── submit-application.php
│   └── update-application-status.php
├── config/
│   └── db.php                    # Database configuration
├── css/
│   └── style.css                 # Custom styles
├── js/
│   └── script.js                 # JavaScript functions
├── uploads/                      # User uploads (resumes, images, logos)
├── database.sql                  # Database schema
├── index.php                     # Home page
├── login.php                     # Login page
├── register.php                  # Registration page
├── jobs.php                      # Job listing page
├── job-details.php               # Job details page
├── post-job.php                  # Post new job (employer)
├── my-applications.php           # View applications (jobseeker)
├── saved-jobs.php                # View saved jobs (jobseeker)
├── profile.php                   # User profile management
├── employer-dashboard.php        # Employer dashboard
├── logout.php                    # Logout functionality
└── README.md                     # This file
```

## Usage

### For Job Seekers

1. **Register**
   - Click "Register" on the home page
   - Select "Job Seeker" as your role
   - Fill in your details and create an account

2. **Complete Profile**
   - Go to "My Profile"
   - Add your skills, experience, education, and resume
   - Upload a profile picture

3. **Search & Browse Jobs**
   - Click "Browse Jobs"
   - Use search and filters to find relevant jobs
   - Click on a job to view details

4. **Apply for Jobs**
   - Click "Apply Now" on job details page
   - Write a cover letter
   - Upload resume (optional)
   - Submit application

5. **Track Applications**
   - Go to "My Applications"
   - View status of all applications
   - Click "View" to see job details again

6. **Save Jobs**
   - Click "Save Job" on job details page
   - View all saved jobs in "Saved Jobs" section

### For Employers

1. **Register**
   - Click "Register" on the home page
   - Select "Employer" as your role
   - Fill in your details and create an account

2. **Complete Company Profile**
   - Go to "My Profile"
   - Enter company name, website, description
   - Upload company logo
   - Set industry and other details

3. **Post Jobs**
   - Click "Post a Job"
   - Fill in job title, description, requirements
   - Set job type, experience level, location
   - Add salary information (optional)
   - Set application deadline
   - Publish the job

4. **Manage Applications**
   - Go to "Dashboard"
   - View all applications received
   - Click on application to review details
   - Update status (pending, reviewed, shortlisted, accepted, rejected)

5. **View Job Statistics**
   - Dashboard shows job posting stats
   - View application count and status breakdown
   - Monitor job views and engagement

## Default Credentials (Test Accounts)

After running the database setup, you can create test accounts through the registration page.

**Admin Access**: Currently, admin features can be accessed by directly modifying the database and setting user role to 'admin'.

## Features Explained

### Search & Filter
- Full-text search across job titles, descriptions, and requirements
- Filter by job type (Full-time, Part-time, Contract, Freelance, Internship)
- Filter by experience level (Entry-level, Mid-level, Senior, Executive)
- Location-based search

### Job Application Process
1. Jobseeker views job details
2. Clicks "Apply Now"
3. Fills cover letter and optionally uploads resume
4. Application submitted and stored
5. Employer reviews in dashboard
6. Employer updates status
7. Jobseeker notified of status change

### Salary Display
- Jobs can include salary ranges
- Displayed as salary badge on job cards
- Searchable by salary range (with future enhancement)

### Saved Jobs
- Jobseekers can save favorite jobs for later
- Access saved jobs from dedicated page
- Remove jobs from saved list
- Quick apply from saved jobs

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` function
- **SQL Injection Prevention**: Prepared statements for database queries
- **Session Management**: Session-based authentication
- **Input Validation**: Server-side validation for all inputs
- **File Upload Security**: File type validation for uploads
- **CSRF Protection**: Ready for CSRF token implementation

## Database Tables

### users
- id, name, email, password, role, phone, profile_image, bio, location, created_at

### jobs
- id, employer_id, title, description, requirements, salary_min, salary_max, job_type, experience_level, location, category, skills_required, posted_date, deadline, status, views

### job_applications
- id, job_id, applicant_id, resume_file, cover_letter, status, applied_date

### saved_jobs
- id, user_id, job_id, saved_date

### employer_details
- id, user_id, company_name, company_website, company_description, company_logo, industry

### jobseeker_profiles
- id, user_id, skills, experience_years, education, current_job_title, current_company, resume_file

### messages
- id, sender_id, recipient_id, subject, message, is_read, sent_date

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/db.php`
- Ensure MySQL server is running
- Verify database exists

### File Upload Error
- Ensure `uploads` folder exists and has write permissions
- Check file size limits in `php.ini`
- Verify file type is allowed

### Session Issues
- Clear browser cookies
- Check `php.ini` session settings
- Ensure session folder has write permissions

## Future Enhancements

- Email notifications for job alerts
- Advanced analytics for employers
- Job recommendations using AI
- Video interview integration
- Payment gateway for premium features
- Mobile app development
- Two-factor authentication
- API for third-party integrations
- Email verification
- Advanced resume parsing
- Skills matching algorithm
- Company reviews and ratings

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## API Documentation

All API endpoints are located in the `api/` folder and handle AJAX requests for:

- `save-job.php`: Save job to favorites
- `remove-saved-job.php`: Remove saved job
- `submit-application.php`: Submit job application
- `update-application-status.php`: Update application status
- `delete-application.php`: Delete application
- `get-notifications.php`: Fetch user notifications
- `mark-notification-read.php`: Mark notification as read

## Performance Optimization

The system includes:
- Database indexing on frequently searched columns
- Pagination for large datasets
- CSS and JavaScript minification ready
- Prepared statements to prevent SQL injection
- Caching-friendly URL structures

## License

This project is provided as-is for educational and commercial use.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Check the database schema
4. Verify all configuration settings

## Contributing

You can enhance this system by:
- Adding email notification features
- Implementing advanced search filters
- Creating an admin panel
- Adding payment integration
- Building mobile responsive improvements
- Creating API documentation

---

**Built with:** PHP, MySQL, HTML5, CSS3, JavaScript, Bootstrap 5

**Version:** 1.0.0

**Last Updated:** 2024
