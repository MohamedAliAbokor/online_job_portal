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

// Get saved jobs
$query = "SELECT j.*, u.name as company_name, sj.saved_date 
          FROM saved_jobs sj 
          JOIN jobs j ON sj.job_id = j.id 
          JOIN users u ON j.employer_id = u.id 
          WHERE sj.user_id = ? 
          ORDER BY sj.saved_date DESC 
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('iii', $_SESSION['user_id'], $per_page, $offset);
$stmt->execute();
$jobs = $stmt->get_result();

// Count total saved jobs
$count = $conn->prepare("SELECT COUNT(*) as total FROM saved_jobs WHERE user_id = ?");
$count->bind_param('i', $_SESSION['user_id']);
$count->execute();
$total = $count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Jobs - Job Portal</title>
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
                            <li><a class="dropdown-item" href="my-applications.php">My Applications</a></li>
                            <li><a class="dropdown-item active" href="saved-jobs.php">Saved Jobs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="mb-4"><i class="bi bi-bookmark-fill"></i> Saved Jobs (<?php echo $total; ?>)</h2>

        <?php if ($jobs->num_rows > 0): ?>
            <div class="row">
                <?php while ($job = $jobs->fetch_assoc()): ?>
                    <div class="col-12 mb-4">
                        <a href="job-details.php?id=<?php echo $job['id']; ?>" style="text-decoration: none; color: inherit;">
                            <div class="card job-card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <h5 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h5>
                                            <p class="company-name"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company_name']); ?></p>
                                            <p class="text-muted mb-3"><?php echo htmlspecialchars(substr($job['description'], 0, 150)); ?>...</p>
                                            <div class="job-meta">
                                                <span class="meta-item"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                                <span class="meta-item"><i class="bi bi-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
                                                <span class="meta-item"><i class="bi bi-graph-up"></i> <?php echo htmlspecialchars($job['experience_level']); ?></span>
                                            </div>
                                            <?php if ($job['salary_min']): ?>
                                                <div class="mt-3">
                                                    <span class="salary-badge"><?php echo htmlspecialchars($job['salary_currency']) . ' ' . number_format($job['salary_min']) . ' - ' . number_format($job['salary_max']); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-3 text-end">
                                            <small class="text-muted d-block mb-3">Saved: <?php echo date('M d, Y', strtotime($job['saved_date'])); ?></small>
                                            <button class="btn btn-sm btn-warning" onclick="removeSavedJob(<?php echo $job['id']; ?>)">
                                                <i class="bi bi-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="saved-jobs.php?page=1">First</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="saved-jobs.php?page=<?php echo $page-1; ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="saved-jobs.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="saved-jobs.php?page=<?php echo $page+1; ?>">Next</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="saved-jobs.php?page=<?php echo $total_pages; ?>">Last</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> You haven't saved any jobs yet. 
                <a href="jobs.php">Browse jobs</a> and save your favorites!
            </div>
        <?php endif; ?>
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
