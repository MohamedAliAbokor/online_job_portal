<?php
session_start();
include 'config/db.php';

// Helper function for time ago
function timeAgo($dateString) {
    $seconds = floor((time() - strtotime($dateString)));
    $interval = $seconds / 31536000;
    if ($interval > 1) return floor($interval) . " years ago";
    $interval = $seconds / 2592000;
    if ($interval > 1) return floor($interval) . " months ago";
    $interval = $seconds / 86400;
    if ($interval > 1) return floor($interval) . " days ago";
    $interval = $seconds / 3600;
    if ($interval > 1) return floor($interval) . " hours ago";
    $interval = $seconds / 60;
    if ($interval > 1) return floor($interval) . " minutes ago";
    return floor($seconds) . " seconds ago";
}

// If user is logged in, show homepage
if (isset($_SESSION['user_id'])) {
    // Get statistics
    $total_jobs = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE status='active'")->fetch_assoc()['count'];
    $total_companies = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='employer'")->fetch_assoc()['count'];
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='jobseeker'")->fetch_assoc()['count'];

    // Get latest jobs
    $latest_jobs = $conn->query("SELECT j.*, u.name as company_name FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.status='active' ORDER BY j.posted_date DESC LIMIT 6");
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Find Your Dream Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><i class="bi bi-briefcase-fill"></i> JobPortal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="jobs.php">Browse Jobs</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?php echo substr($_SESSION['user_name'], 0, 10); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <?php if ($_SESSION['user_role'] === 'employer'): ?>
                                    <li><a class="dropdown-item" href="post-job.php">Post a Job</a></li>
                                    <li><a class="dropdown-item" href="employer-dashboard.php">Dashboard</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="my-applications.php">My Applications</a></li>
                                    <li><a class="dropdown-item" href="saved-jobs.php">Saved Jobs</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white ms-2" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1>Find Your Dream Job Today</h1>
            <p>Explore thousands of job listings from top companies worldwide</p>
            <div class="row mt-4">
                <div class="col-md-8 mx-auto">
                    <form method="GET" action="jobs.php" id="searchForm">
                        <div class="input-group input-group-lg">
                            <input type="text" name="search" class="form-control" placeholder="Job title, skills, or company..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo number_format($total_jobs); ?></h3>
                        <p class="stat-label">Active Job Postings</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo number_format($total_companies); ?></h3>
                        <p class="stat-label">Registered Companies</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo number_format($total_users); ?></h3>
                        <p class="stat-label">Job Seekers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Jobs Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Latest Job Opportunities</h2>
            <div class="row">
                <?php if ($latest_jobs->num_rows > 0): ?>
                    <?php while ($job = $latest_jobs->fetch_assoc()): ?>
                        <div class="col-md-6 mb-4">
                            <a href="job-details.php?id=<?php echo $job['id']; ?>" style="text-decoration: none; color: inherit;">
                                <div class="card job-card h-100">
                                    <div class="card-body">
                                        <h5 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h5>
                                        <p class="company-name"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company_name']); ?></p>
                                        <p class="text-muted mb-3"><?php echo htmlspecialchars(substr($job['description'], 0, 100)); ?>...</p>
                                        <div class="job-meta">
                                            <span class="meta-item"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                            <span class="meta-item"><i class="bi bi-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
                                        </div>
                                        <div class="mt-3">
                                            <?php if ($job['salary_min']): ?>
                                                <span class="salary-badge"><?php echo htmlspecialchars($job['salary_currency']) . ' ' . number_format($job['salary_min']) . ' - ' . number_format($job['salary_max']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <small class="text-muted"><i class="bi bi-clock"></i> Posted <?php echo timeAgo($job['posted_date']); ?></small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center text-muted">No jobs available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-5">
                <a href="jobs.php" class="btn btn-primary btn-lg">View All Jobs</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose JobPortal?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-search" style="font-size: 3rem; color: #007bff;"></i>
                        <h4 class="mt-3">Easy Search</h4>
                        <p class="text-muted">Find jobs using advanced filters and search tools to match your criteria.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-lightning-fill" style="font-size: 3rem; color: #007bff;"></i>
                        <h4 class="mt-3">Quick Apply</h4>
                        <p class="text-muted">Apply to multiple jobs instantly with your saved profile and resume.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-shield-check" style="font-size: 3rem; color: #007bff;"></i>
                        <h4 class="mt-3">Secure & Verified</h4>
                        <p class="text-muted">All employers are verified to ensure a safe and reliable job search.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4">
                    <h5>JobPortal</h5>
                    <p>Your premier job search platform connecting talents with opportunities.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="jobs.php" class="text-white-50">Browse Jobs</a></li>
                        <li><a href="#" class="text-white-50">For Employers</a></li>
                        <li><a href="#" class="text-white-50">About Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="text-white-50">Email: info@jobportal.com<br>Phone: +1 (555) 123-4567</p>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center text-white-50 mb-0">&copy; 2024 JobPortal. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
    <?php
} else {
    // User not logged in - show login page
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $conn->real_escape_string(trim($_POST['email']));
        $password = trim($_POST['password']);

        if (empty($email) || empty($password)) {
            $error = "Email and password are required.";
        } else {
            $result = $conn->query("SELECT id, name, password, role FROM users WHERE email='$email'");
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                }
            } else {
                $error = "Invalid email or password.";
            }
        }
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2><i class="bi bi-briefcase-fill"></i> JobPortal</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" name="validate">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block w-100">Login</button>
            </form>

            <hr class="my-3">

            <p class="text-center">
                Don't have an account? <a href="register.php">Register here</a>
            </p>
            <p class="text-center text-muted small">
                <a href="forgot-password.php">Forgot Password?</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
    <?php
}
?>
