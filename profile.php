<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user details
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $location = $conn->real_escape_string(trim($_POST['location']));
    $bio = $conn->real_escape_string(trim($_POST['bio']));

    // Handle profile image upload
    $profile_image = $user['profile_image'];
    if ($_FILES['profile_image']['name']) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $profile_image = "profile_" . $user_id . "." . $file_extension;
        $target_file = $target_dir . $profile_image;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
            // Image uploaded successfully
        } else {
            $error = "Failed to upload image.";
        }
    }

    if (empty($name)) {
        $error = "Name is required.";
    } else {
        $update = $conn->prepare("UPDATE users SET name = ?, phone = ?, location = ?, bio = ?, profile_image = ? WHERE id = ?");
        $update->bind_param('sssssi', $name, $phone, $location, $bio, $profile_image, $user_id);

        if ($update->execute()) {
            $_SESSION['user_name'] = $name;
            $user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
            $success = "Profile updated successfully!";
        } else {
            $error = "Error updating profile.";
        }
    }

    // Handle employer profile update
    if ($_SESSION['user_role'] == 'employer') {
        $company_name = $conn->real_escape_string(trim($_POST['company_name']));
        $company_website = $conn->real_escape_string(trim($_POST['company_website']));
        $company_description = $conn->real_escape_string(trim($_POST['company_description']));
        $industry = $conn->real_escape_string(trim($_POST['industry']));

        $company_logo = '';
        $employer = $conn->query("SELECT company_logo FROM employer_details WHERE user_id = $user_id")->fetch_assoc();
        if ($employer) {
            $company_logo = $employer['company_logo'];
        }

        if ($_FILES['company_logo']['name']) {
            $target_dir = "uploads/";
            $file_extension = pathinfo($_FILES['company_logo']['name'], PATHINFO_EXTENSION);
            $company_logo = "company_" . $user_id . "." . $file_extension;
            $target_file = $target_dir . $company_logo;

            if (!move_uploaded_file($_FILES['company_logo']['tmp_name'], $target_file)) {
                $error = "Failed to upload logo.";
            }
        }

        $check = $conn->query("SELECT id FROM employer_details WHERE user_id = $user_id");
        if ($check->num_rows > 0) {
            $update_emp = $conn->prepare("UPDATE employer_details SET company_name = ?, company_website = ?, company_description = ?, industry = ?, company_logo = ? WHERE user_id = ?");
            $update_emp->bind_param('sssssi', $company_name, $company_website, $company_description, $industry, $company_logo, $user_id);
        } else {
            $update_emp = $conn->prepare("INSERT INTO employer_details (user_id, company_name, company_website, company_description, industry, company_logo) VALUES (?, ?, ?, ?, ?, ?)");
            $update_emp->bind_param('isssss', $user_id, $company_name, $company_website, $company_description, $industry, $company_logo);
        }
        $update_emp->execute();
    }

    // Handle job seeker profile update
    if ($_SESSION['user_role'] == 'jobseeker') {
        $skills = $conn->real_escape_string(trim($_POST['skills']));
        $experience_years = !empty($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0;
        $education = $conn->real_escape_string(trim($_POST['education']));
        $current_job_title = $conn->real_escape_string(trim($_POST['current_job_title']));
        $current_company = $conn->real_escape_string(trim($_POST['current_company']));

        $check = $conn->query("SELECT id FROM jobseeker_profiles WHERE user_id = $user_id");
        if ($check->num_rows > 0) {
            $update_js = $conn->prepare("UPDATE jobseeker_profiles SET skills = ?, experience_years = ?, education = ?, current_job_title = ?, current_company = ? WHERE user_id = ?");
            $update_js->bind_param('ssissi', $skills, $experience_years, $education, $current_job_title, $current_company, $user_id);
        } else {
            $update_js = $conn->prepare("INSERT INTO jobseeker_profiles (user_id, skills, experience_years, education, current_job_title, current_company) VALUES (?, ?, ?, ?, ?, ?)");
            $update_js->bind_param('isisss', $user_id, $skills, $experience_years, $education, $current_job_title, $current_company);
        }
        $update_js->execute();
    }
}

// Get employer details
$employer = null;
if ($_SESSION['user_role'] == 'employer') {
    $employer = $conn->query("SELECT * FROM employer_details WHERE user_id = $user_id")->fetch_assoc();
}

// Get job seeker details
$jobseeker = null;
if ($_SESSION['user_role'] == 'jobseeker') {
    $jobseeker = $conn->query("SELECT * FROM jobseeker_profiles WHERE user_id = $user_id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Job Portal</title>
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
                            <li><a class="dropdown-item active" href="profile.php">My Profile</a></li>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="mb-4"><i class="bi bi-person"></i> My Profile</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-3">
                                    <?php if ($user['profile_image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile" class="profile-image" style="max-width: 120px;">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle" style="font-size: 5rem; color: #ccc;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group mb-3">
                                        <label for="profile_image">Profile Picture</label>
                                        <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                                        <small class="text-muted">Max 5MB. Format: JPG, PNG, GIF</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required value="<?php echo htmlspecialchars($user['name']); ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email">Email Address</label>
                                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                        <small class="text-muted">Email cannot be changed</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="phone">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="location">Location</label>
                                <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">
                            </div>

                            <div class="form-group mb-3">
                                <label for="bio">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Employer Specific Information -->
                    <?php if ($_SESSION['user_role'] == 'employer' && $employer): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Company Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="company_name">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" required value="<?php echo htmlspecialchars($employer['company_name'] ?? ''); ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="company_website">Company Website</label>
                                    <input type="url" class="form-control" id="company_website" name="company_website" value="<?php echo htmlspecialchars($employer['company_website'] ?? ''); ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="industry">Industry</label>
                                    <input type="text" class="form-control" id="industry" name="industry" value="<?php echo htmlspecialchars($employer['industry'] ?? ''); ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="company_description">Company Description</label>
                                    <textarea class="form-control" id="company_description" name="company_description" rows="4"><?php echo htmlspecialchars($employer['company_description'] ?? ''); ?></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="company_logo">Company Logo</label>
                                    <?php if ($employer['company_logo']): ?>
                                        <div class="mb-2">
                                            <img src="uploads/<?php echo htmlspecialchars($employer['company_logo']); ?>" alt="Company Logo" style="max-height: 100px;">
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" class="form-control" id="company_logo" name="company_logo" accept="image/*">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Job Seeker Specific Information -->
                    <?php if ($_SESSION['user_role'] == 'jobseeker' && $jobseeker): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Professional Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="current_job_title">Current Job Title</label>
                                            <input type="text" class="form-control" id="current_job_title" name="current_job_title" value="<?php echo htmlspecialchars($jobseeker['current_job_title'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="current_company">Current Company</label>
                                            <input type="text" class="form-control" id="current_company" name="current_company" value="<?php echo htmlspecialchars($jobseeker['current_company'] ?? ''); ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="experience_years">Years of Experience</label>
                                            <input type="number" class="form-control" id="experience_years" name="experience_years" value="<?php echo $jobseeker['experience_years'] ?? ''; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="skills">Skills (comma-separated)</label>
                                    <input type="text" class="form-control" id="skills" name="skills" placeholder="PHP, JavaScript, MySQL..." value="<?php echo htmlspecialchars($jobseeker['skills'] ?? ''); ?>">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="education">Education</label>
                                    <textarea class="form-control" id="education" name="education" rows="3"><?php echo htmlspecialchars($jobseeker['education'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Save Changes
                        </button>
                        <a href="index.php" class="btn btn-secondary btn-lg">Cancel</a>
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
