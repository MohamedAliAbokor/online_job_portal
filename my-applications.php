<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'jobseeker') {
    header("Location: login.php");
    exit();
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Get user's applications
$query = "SELECT ja.*, j.title, j.location, j.job_type, u.name as company_name 
          FROM job_applications ja 
          JOIN jobs j ON ja.job_id = j.id 
          JOIN users u ON j.employer_id = u.id 
          WHERE ja.applicant_id = ? 
          ORDER BY ja.applied_date DESC 
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('iii', $_SESSION['user_id'], $per_page, $offset);
$stmt->execute();
$applications = $stmt->get_result();

// Count total applications
$count = $conn->prepare("SELECT COUNT(*) as total FROM job_applications WHERE applicant_id = ?");
$count->bind_param('i', $_SESSION['user_id']);
$count->execute();
$total = $count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $per_page);

// Get statistics
$pending_stmt = $conn->prepare("SELECT COUNT(*) as count FROM job_applications WHERE applicant_id = ? AND status = 'pending'");
$pending_stmt->bind_param('i', $_SESSION['user_id']);
$pending_stmt->execute();
$pending = $pending_stmt->get_result()->fetch_assoc()['count'];

$stats = array(
    'total' => $total,
    'pending' => $pending,
    'reviewed' => 0,
    'shortlisted' => 0,
    'rejected' => 0,
    'accepted' => 0
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo substr($_SESSION['user_name'], 0, 10); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item active" href="my-applications.php">My Applications</a></li>
                            <li><a class="dropdown-item" href="saved-jobs.php">Saved Jobs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="mb-4"><i class="bi bi-file-text"></i> My Applications</h2>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $total; ?></h3>
                    <p class="stat-label">Total Applications</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number text-warning">0</h3>
                    <p class="stat-label">Pending</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number text-info">0</h3>
                    <p class="stat-label">Shortlisted</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number text-success">0</h3>
                    <p class="stat-label">Accepted</p>
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Application History</h5>
            </div>
            <div class="card-body">
                <?php if ($applications->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Location</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($app = $applications->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <a href="job-details.php?id=<?php echo $app['job_id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($app['title']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                                        <td><?php echo htmlspecialchars($app['location']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($app['applied_date'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $app['status']; ?>">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="job-details.php?id=<?php echo $app['job_id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="my-applications.php?page=1">First</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="my-applications.php?page=<?php echo $page-1; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="my-applications.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="my-applications.php?page=<?php echo $page+1; ?>">Next</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="my-applications.php?page=<?php echo $total_pages; ?>">Last</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> You haven't applied for any jobs yet. 
                        <a href="jobs.php">Browse jobs</a> to start applying.
                    </div>
                <?php endif; ?>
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
