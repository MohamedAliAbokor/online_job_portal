<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'employer') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $requirements = $conn->real_escape_string(trim($_POST['requirements']));
    $salary_min = !empty($_POST['salary_min']) ? (float)$_POST['salary_min'] : null;
    $salary_max = !empty($_POST['salary_max']) ? (float)$_POST['salary_max'] : null;
    $job_type = $conn->real_escape_string($_POST['job_type']);
    $experience_level = $conn->real_escape_string($_POST['experience_level']);
    $location = $conn->real_escape_string(trim($_POST['location']));
    $category = $conn->real_escape_string(trim($_POST['category']));
    $skills = $conn->real_escape_string(trim($_POST['skills']));
    $deadline = !empty($_POST['deadline']) ? $conn->real_escape_string($_POST['deadline']) : null;

    if (empty($title) || empty($description) || empty($job_type) || empty($location)) {
        $error = "Title, description, job type, and location are required.";
    } else {
        $insert = $conn->prepare("INSERT INTO jobs (employer_id, title, description, requirements, salary_min, salary_max, job_type, experience_level, location, category, skills_required, deadline) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $insert->bind_param('isssddssssss', $_SESSION['user_id'], $title, $description, $requirements, $salary_min, $salary_max, $job_type, $experience_level, $location, $category, $skills, $deadline);
        
        if ($insert->execute()) {
            $success = "Job posted successfully!";
        } else {
            $error = "Error posting job. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Job Portal</title>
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
                            <li><a class="dropdown-item active" href="post-job.php">Post a Job</a></li>
                            <li><a class="dropdown-item" href="employer-dashboard.php">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <h2 class="mb-4">Post a New Job</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <a href="employer-dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    <hr>
                <?php endif; ?>

                <form method="POST" name="validate">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Job Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="title">Job Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="title" name="title" required value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="category">Job Category</label>
                                        <input type="text" class="form-control" id="category" name="category" value="<?php echo isset($_POST['category']) ? htmlspecialchars($_POST['category']) : ''; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="description">Job Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="5" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label for="requirements">Requirements</label>
                                <textarea class="form-control" id="requirements" name="requirements" rows="4"><?php echo isset($_POST['requirements']) ? htmlspecialchars($_POST['requirements']) : ''; ?></textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label for="skills">Skills Required (comma-separated)</label>
                                <input type="text" class="form-control" id="skills" name="skills" placeholder="PHP, JavaScript, MySQL..." value="<?php echo isset($_POST['skills']) ? htmlspecialchars($_POST['skills']) : ''; ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="location">Location <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="location" name="location" required value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="job_type">Job Type <span class="text-danger">*</span></label>
                                        <select class="form-select" id="job_type" name="job_type" required>
                                            <option value="">Select Job Type</option>
                                            <option value="Full-time" <?php echo isset($_POST['job_type']) && $_POST['job_type'] == 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                                            <option value="Part-time" <?php echo isset($_POST['job_type']) && $_POST['job_type'] == 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                                            <option value="Contract" <?php echo isset($_POST['job_type']) && $_POST['job_type'] == 'Contract' ? 'selected' : ''; ?>>Contract</option>
                                            <option value="Freelance" <?php echo isset($_POST['job_type']) && $_POST['job_type'] == 'Freelance' ? 'selected' : ''; ?>>Freelance</option>
                                            <option value="Internship" <?php echo isset($_POST['job_type']) && $_POST['job_type'] == 'Internship' ? 'selected' : ''; ?>>Internship</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="experience_level">Experience Level</label>
                                        <select class="form-select" id="experience_level" name="experience_level">
                                            <option value="Entry-level" <?php echo (!isset($_POST['experience_level']) || $_POST['experience_level'] == 'Entry-level') ? 'selected' : ''; ?>>Entry-level</option>
                                            <option value="Mid-level" <?php echo isset($_POST['experience_level']) && $_POST['experience_level'] == 'Mid-level' ? 'selected' : ''; ?>>Mid-level</option>
                                            <option value="Senior" <?php echo isset($_POST['experience_level']) && $_POST['experience_level'] == 'Senior' ? 'selected' : ''; ?>>Senior</option>
                                            <option value="Executive" <?php echo isset($_POST['experience_level']) && $_POST['experience_level'] == 'Executive' ? 'selected' : ''; ?>>Executive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="deadline">Application Deadline</label>
                                        <input type="date" class="form-control" id="deadline" name="deadline" value="<?php echo isset($_POST['deadline']) ? htmlspecialchars($_POST['deadline']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">Salary Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="salary_min">Minimum Salary</label>
                                        <input type="number" class="form-control" id="salary_min" name="salary_min" step="0.01" value="<?php echo isset($_POST['salary_min']) ? htmlspecialchars($_POST['salary_min']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="salary_max">Maximum Salary</label>
                                        <input type="number" class="form-control" id="salary_max" name="salary_max" step="0.01" value="<?php echo isset($_POST['salary_max']) ? htmlspecialchars($_POST['salary_max']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Post Job
                        </button>
                        <a href="employer-dashboard.php" class="btn btn-secondary btn-lg">Cancel</a>
                    </div>
                </form>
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
