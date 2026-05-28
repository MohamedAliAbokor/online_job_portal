<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'employer') {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];

// Get employer details
$employer = $conn->query("SELECT * FROM employer_details WHERE user_id = $employer_id")->fetch_assoc();

// Get statistics
$total_jobs = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE employer_id = $employer_id")->fetch_assoc()['count'];
$active_jobs = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE employer_id = $employer_id AND status = 'active'")->fetch_assoc()['count'];
$total_applications = $conn->query("SELECT COUNT(*) as count FROM job_applications ja 
                                    JOIN jobs j ON ja.job_id = j.id 
                                    WHERE j.employer_id = $employer_id")->fetch_assoc()['count'];

// Get latest applications
$latest_apps = $conn->query("SELECT ja.*, j.title, u.name as applicant_name, u.email 
                             FROM job_applications ja 
                             JOIN jobs j ON ja.job_id = j.id 
                             JOIN users u ON ja.applicant_id = u.id 
                             WHERE j.employer_id = $employer_id 
                             ORDER BY ja.applied_date DESC 
                             LIMIT 10");

// Get recent jobs
$recent_jobs = $conn->query("SELECT id, title, status, views, posted_date FROM jobs 
                             WHERE employer_id = $employer_id 
                             ORDER BY posted_date DESC 
                             LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard - Job Portal</title>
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo substr($_SESSION['user_name'], 0, 10); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="post-job.php">Post a Job</a></li>
                            <li><a class="dropdown-item active" href="employer-dashboard.php">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container-fluid">
            <h1>Employer Dashboard</h1>
            <p class="text-white-50">Manage your job postings and applications</p>
        </div>
    </div>

    <div class="container-fluid py-5">
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $total_jobs; ?></h3>
                    <p class="stat-label">Total Jobs Posted</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $active_jobs; ?></h3>
                    <p class="stat-label">Active Jobs</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $total_applications; ?></h3>
                    <p class="stat-label">Total Applications</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3 class="stat-number">
                        <?php 
                        $shortlisted = $conn->query("SELECT COUNT(*) as count FROM job_applications ja 
                                                    JOIN jobs j ON ja.job_id = j.id 
                                                    WHERE j.employer_id = $employer_id AND ja.status = 'shortlisted'")->fetch_assoc()['count'];
                        echo $shortlisted;
                        ?>
                    </h3>
                    <p class="stat-label">Shortlisted</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Jobs -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Jobs</h5>
                        <a href="post-job.php" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-circle"></i> Post Job
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_jobs->num_rows > 0): ?>
                                    <?php while ($job = $recent_jobs->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars(substr($job['title'], 0, 20)); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $job['status']; ?>">
                                                    <?php echo ucfirst($job['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo number_format($job['views']); ?></td>
                                            <td>
                                                <a href="job-details.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No jobs posted yet</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-center">
                        <a href="jobs.php?employer_id=<?php echo $employer_id; ?>">View All Jobs</a>
                    </div>
                </div>
            </div>

            <!-- Latest Applications -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Latest Applications</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Job Title</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($latest_apps->num_rows > 0): ?>
                                    <?php while ($app = $latest_apps->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($app['email']); ?>">
                                                    <?php echo htmlspecialchars(substr($app['applicant_name'], 0, 15)); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars(substr($app['title'], 0, 15)); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $app['status']; ?>">
                                                    <?php echo ucfirst($app['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d', strtotime($app['applied_date'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No applications yet</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="post-job.php" class="btn btn-primary me-2">
                            <i class="bi bi-plus-circle"></i> Post New Job
                        </a>
                        <a href="profile.php" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit Company Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <p class="text-center text-white-50 mb-0">&copy; 2024 JobPortal. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
