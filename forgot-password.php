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
$resetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = 'Fadlan gali email-kaaga.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email aan sax ahayn.';
    } else {
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $token = bin2hex(random_bytes(16));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $update = $conn->prepare("UPDATE users SET password_reset_token = ?, password_reset_expires = ? WHERE email = ?");
            $update->bind_param('sss', $token, $expires, $email);
            $update->execute();
            $update->close();

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $resetLink = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
            $resetLink = rtrim($resetLink, '/\\') . '/reset-password.php?token=' . urlencode($token);

            $subject = 'Password Reset Request';
            $messageBody = "Hello " . $user['name'] . ",\n\n" .
                "We received a request to reset your password. Click the link below to reset it:\n\n" .
                $resetLink . "\n\n" .
                "If you did not request a password reset, please ignore this message.\n\n" .
                "Regards,\nJobPortal Team";

            $headers = 'From: no-reply@' . $_SERVER['HTTP_HOST'] . "\r\n" .
                       'Reply-To: no-reply@' . $_SERVER['HTTP_HOST'] . "\r\n" .
                       'X-Mailer: PHP/' . phpversion();

            if (mail($email, $subject, $messageBody, $headers)) {
                $success = 'Haddii email-kaagu jiro, waxaad heli doontaa link cusub oo password kaaga dib loogu dhigo.';
            } else {
                $success = 'Link-ga password-ka dib loo dhigo waa la abuuray. Haddii email-ku aanu shaqaynaynin deegaankaaga, isticmaal link-gan:';
            }
        } else {
            $success = 'Haddii email-kaagu jiro, waxaad heli doontaa link cusub oo password kaaga dib loogu dhigo.';
        }

        if (!empty($resetLink)) {
            $success .= '<br><a href="' . htmlspecialchars($resetLink) . '">Reset your password</a>';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2><i class="bi bi-lock-fill"></i> Reset Password</h2>
            <p class="text-muted">Enter your account email and we will send you a reset link.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" name="validate">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-block w-100">Send Reset Link</button>
            </form>

            <hr class="my-3">
            <p class="text-center">
                Remember your password? <a href="login.php">Login here</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
