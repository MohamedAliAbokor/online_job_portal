<?php
session_start();
include 'config/db.php';

// Get filter and search parameters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $conn->real_escape_string($_GET['filter']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build query
$where = "WHERE j.status = 'active'";
$params = array();

if (!empty($search)) {
    $search_term = "%$search%";
    $where .= " AND (j.title LIKE ? OR j.description LIKE ? OR j.requirements LIKE ?)";
    $params = array($search_term, $search_term, $search_term);
}

if (!empty($filter)) {
    switch($filter) {
        case 'freelance':
            $where .= " AND j.job_type = 'Freelance'";
            break;
        case 'fulltime':
            $where .= " AND j.job_type = 'Full-time'";
            break;
        case 'parttime':
            $where .= " AND j.job_type = 'Part-time'";
            break;
        case 'entry':
            $where .= " AND j.experience_level = 'Entry-level'";
            break;
        case 'senior':
            $where .= " AND j.experience_level = 'Senior'";
            break;
    }
}

// Count total jobs
$count_query = "SELECT COUNT(*) as total FROM jobs j $where";
if (!empty($params)) {
    $stmt = $conn->prepare($count_query);
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $total = $conn->query($count_query)->fetch_assoc()['total'];
}

$total_pages = ceil($total / $per_page);

// Get jobs
$query = "SELECT j.*, u.name as company_name, ed.company_logo FROM jobs j 
          JOIN users u ON j.employer_id = u.id 
          LEFT JOIN employer_details ed ON u.id = ed.user_id 
          $where 
          ORDER BY j.posted_date DESC 
          LIMIT $per_page OFFSET $offset";

if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $jobs = $stmt->get_result();
} else {
    $jobs = $conn->query($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - Job Portal</title>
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
                        <a class="nav-link active" href="jobs.php">Browse Jobs</a>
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
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-md-3">
                <div class="filter-panel">
                    <h5 class="filter-title"><i class="bi bi-funnel"></i> Filters</h5>
                    
                    <!-- Search -->
                    <form method="GET" id="filterForm" action="jobs.php">
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Job title or skill..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Job Type</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="filter" id="fulltime" value="fulltime" <?php echo $filter == 'fulltime' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="fulltime">Full-time</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="filter" id="parttime" value="parttime" <?php echo $filter == 'parttime' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="parttime">Part-time</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="filter" id="freelance" value="freelance" <?php echo $filter == 'freelance' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="freelance">Freelance</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Experience Level</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="filter" id="entry" value="entry" <?php echo $filter == 'entry' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="entry">Entry-level</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="filter" id="senior" value="senior" <?php echo $filter == 'senior' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="senior">Senior</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Apply Filters</button>
                        <a href="jobs.php" class="btn btn-secondary w-100">Clear Filters</a>
                    </form>
                </div>
            </div>

            <!-- Jobs List -->
            <div class="col-md-9">
                <h2 class="mb-4">
                    <?php if (!empty($search)): ?>
                        Search Results for "<?php echo htmlspecialchars($search); ?>"
                    <?php else: ?>
                        All Available Jobs
                    <?php endif; ?>
                </h2>
                <p class="text-muted mb-4">Found <?php echo number_format($total); ?> job(s)</p>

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
                                                    <div class="mt-3">
                                                        <?php if ($job['salary_min']): ?>
                                                            <span class="salary-badge"><?php echo htmlspecialchars($job['salary_currency']) . ' ' . number_format($job['salary_min']) . ' - ' . number_format($job['salary_max']); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 text-end">
                                                    <small class="text-muted d-block mb-3"><i class="bi bi-clock"></i> Posted <?php echo date('M d, Y', strtotime($job['posted_date'])); ?></small>
                                                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'jobseeker'): ?>
                                                        <button class="btn btn-sm btn-outline-primary" onclick="saveJob(<?php echo $job['id']; ?>)">
                                                            <i class="bi bi-bookmark"></i> Save
                                                        </button>
                                                    <?php endif; ?>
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
                                        <a class="page-link" href="jobs.php?page=1&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">First</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="jobs.php?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="jobs.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="jobs.php?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">Next</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="jobs.php?page=<?php echo $total_pages; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">Last</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">No jobs found matching your criteria. Try adjusting your filters.</div>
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
