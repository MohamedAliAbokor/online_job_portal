<?php
session_start();
include 'config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: jobs.php");
    exit();
}

$job_id = (int)$_GET['id'];

// Get job details
$job_query = $conn->prepare("SELECT j.*, u.name as company_name, ed.* FROM jobs j 
                            JOIN users u ON j.employer_id = u.id 
                            LEFT JOIN employer_details ed ON u.id = ed.user_id 
                            WHERE j.id = ?");
$job_query->bind_param('i', $job_id);
$job_query->execute();
$result = $job_query->get_result();

if ($result->num_rows == 0) {
    header("Location: jobs.php");
    exit();
}

$job = $result->fetch_assoc();

// Update view count
$conn->query("UPDATE jobs SET views = views + 1 WHERE id = $job_id");

// Check if user has already applied
$has_applied = false;
if (isset($_SESSION['user_id'])) {
    $check_apply = $conn->prepare("SELECT id FROM job_applications WHERE job_id = ? AND applicant_id = ?");
    $check_apply->bind_param('ii', $job_id, $_SESSION['user_id']);
    $check_apply->execute();
    $has_applied = $check_apply->get_result()->num_rows > 0;
}

// Check if job is saved
$is_saved = false;
if (isset($_SESSION['user_id'])) {
    $check_saved = $conn->prepare("SELECT id FROM saved_jobs WHERE job_id = ? AND user_id = ?");
    $check_saved->bind_param('ii', $job_id, $_SESSION['user_id']);
    $check_saved->execute();
    $is_saved = $check_saved->get_result()->num_rows > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['title']); ?> - Job Portal</title>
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

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8">
                <!-- Job Details -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-start">
                            <div class="col-md-9">
                                <h1 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h1>
                                <p class="company-name mb-3"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company_name']); ?></p>
                                
                                <div class="job-meta mb-4">
                                    <span class="meta-item"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                    <span class="meta-item"><i class="bi bi-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
                                    <span class="meta-item"><i class="bi bi-graph-up"></i> <?php echo htmlspecialchars($job['experience_level']); ?></span>
                                    <span class="meta-item"><i class="bi bi-eye"></i> <?php echo number_format($job['views']); ?> Views</span>
                                </div>

                                <?php if ($job['salary_min']): ?>
                                    <div class="mb-3">
                                        <span class="salary-badge">
                                            <i class="bi bi-currency-dollar"></i>
                                            <?php echo htmlspecialchars($job['salary_currency']); ?> 
                                            <?php echo number_format($job['salary_min']); ?> - <?php echo number_format($job['salary_max']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <p class="text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    Posted on <?php echo date('M d, Y', strtotime($job['posted_date'])); ?>
                                    <?php if ($job['deadline']): ?>
                                        | Deadline: <?php echo date('M d, Y', strtotime($job['deadline'])); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-3 text-end">
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'jobseeker'): ?>
                                    <?php if ($is_saved): ?>
                                        <button class="btn btn-warning w-100 mb-2" onclick="removeSavedJob(<?php echo $job_id; ?>)">
                                            <i class="bi bi-bookmark-fill"></i> Saved
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-outline-warning w-100 mb-2" onclick="saveJob(<?php echo $job_id; ?>)">
                                            <i class="bi bi-bookmark"></i> Save Job
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Job Description</h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                    </div>
                </div>

                <!-- Requirements -->
                <?php if (!empty($job['requirements'])): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Requirements</h5>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Skills -->
                <?php if (!empty($job['skills_required'])): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Skills Required</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach (explode(',', $job['skills_required']) as $skill): ?>
                                <span class="badge bg-primary"><?php echo htmlspecialchars(trim($skill)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Apply Section -->
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'jobseeker'): ?>
                    <div class="card mb-4" style="position: sticky; top: 80px;">
                        <div class="card-body text-center">
                            <?php if ($has_applied): ?>
                                <p class="text-success mb-2"><i class="bi bi-check-circle"></i> You have already applied for this job</p>
                                <a href="my-applications.php" class="btn btn-primary w-100">View Your Applications</a>
                            <?php else: ?>
                                <button class="btn btn-primary btn-lg w-100" data-bs-toggle="modal" data-bs-target="#applicationModal">
                                    <i class="bi bi-send"></i> Apply Now
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php elseif (!isset($_SESSION['user_id'])): ?>
                    <div class="card mb-4" style="position: sticky; top: 80px;">
                        <div class="card-body text-center">
                            <p class="text-muted mb-3">Sign in to apply for this job</p>
                            <a href="login.php" class="btn btn-primary w-100 mb-2">Login</a>
                            <a href="register.php" class="btn btn-outline-primary w-100">Register</a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Company Info -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">About Company</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($job['company_logo'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($job['company_logo']); ?>" alt="Company Logo" class="img-fluid mb-3" style="max-height: 100px;">
                        <?php endif; ?>
                        <h6><?php echo htmlspecialchars($job['company_name']); ?></h6>
                        <?php if (!empty($job['company_description'])): ?>
                            <p class="small text-muted"><?php echo htmlspecialchars(substr($job['company_description'], 0, 150)); ?>...</p>
                        <?php endif; ?>
                        <?php if (!empty($job['company_website'])): ?>
                            <p><a href="<?php echo htmlspecialchars($job['company_website']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Visit Website</a></p>
                        <?php endif; ?>
                        <?php if (!empty($job['location'])): ?>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Modal -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'jobseeker' && !$has_applied): ?>
        <div class="modal fade" id="applicationModal" tabindex="-1" data-job-id="<?php echo $job_id; ?>">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Apply for Position</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="applicationForm">
                        <div class="modal-body">
                            <div class="form-group mb-3">
                                <label for="coverLetter">Cover Letter</label>
                                <textarea class="form-control" id="coverLetter" rows="5" required placeholder="Tell the employer why you're a great fit for this position..."></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label for="resumeFile">Resume (Optional)</label>
                                <input type="file" class="form-control" id="resumeFile" accept=".pdf,.doc,.docx">
                                <small class="text-muted">Max 5MB. Formats: PDF, DOC, DOCX</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="submitApplication()">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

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
