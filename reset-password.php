<?php
session_start();
include 'config/db.php';

function ensurePasswordResetColumns($conn) {
    $columns = [
        'password_reset_token' => 'VARCHAR(255) DEFAULT NULL',
        'password_reset_expires' => 'DATETIME DEFAULT NULL'
    ];

    foreach ($columns as $column => $definition) {
        $result = $conn->query("SHOW COLUMNS FROM users LIKE '$column'");
        if ($result && $result->num_rows === 0) {
            $conn->query("ALTER TABLE users ADD COLUMN $column $definition");
        }
    }
}

ensurePasswordResetColumns($conn);

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = trim($_POST['token']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($token) || empty($password) || empty($confirm_password)) {
        $error = 'Fadlan buuxi dhammaan xogaha.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords ma is waafaqayaan.';
    } elseif (strlen($password) < 6) {
        $error = 'Password-ka waa inuu ahaadaa ugu yaraan 6 xaraf.';
    } else {
        $stmt = $conn->prepare("SELECT id, password_reset_expires FROM users WHERE password_reset_token = ?");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = 'Token aan sax ahayn ama waqti ka dhacay.';
        } else {
            $user = $result->fetch_assoc();
            if (strtotime($user['password_reset_expires']) < time()) {
                $error = 'Token-ka waa uu dhacay. Fadlan codso link cusub.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ?, password_reset_token = NULL, password_reset_expires = NULL WHERE id = ?");
                $update->bind_param('si', $hashed_password, $user['id']);
                $update->execute();

                if ($update->affected_rows >= 0) {
                    $success = 'Password-kaaga waa la cusbooneysiiyay. <a href="login.php">Login halkan</a>.';
                } else {
                    $error = 'Khalad ayaa dhacay. Fadlan isku day mar kale.';
                }
                $update->close();
            }
        }

        $stmt->close();
    }
}

if (empty($token) && !$success) {
    $error = 'Token la’aan. Fadlan isticmaalo link-ga reset password ka.';
}

if (!empty($token) && !$success && empty($error)) {
    $stmt = $conn->prepare("SELECT id, password_reset_expires FROM users WHERE password_reset_token = ?");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        $error = 'Token aan sax ahayn ama waqti ka dhacay.';
    } else {
        $user = $result->fetch_assoc();
        if (strtotime($user['password_reset_expires']) < time()) {
            $error = 'Token-ka waa uu dhacay. Fadlan codso link cusub.';
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2><i class="bi bi-key-fill"></i> Password Reset</h2>
            <p class="text-muted">Set a new password for your account.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (!$success && empty($error) || !$success && !empty($token) && empty($error)): ?>
                <form method="POST" name="validate">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                <i class="bi bi-eye" id="password-toggle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                <i class="bi bi-eye" id="confirm_password-toggle"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block w-100">Reset Password</button>
                </form>
            <?php endif; ?>

            <hr class="my-3">
            <p class="text-center">
                <a href="forgot-password.php">Request a new reset link</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = document.getElementById(fieldId + '-toggle');
            if (field.type === 'password') {
                field.type = 'text';
                toggle.classList.remove('bi-eye');
                toggle.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                toggle.classList.remove('bi-eye-slash');
                toggle.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
