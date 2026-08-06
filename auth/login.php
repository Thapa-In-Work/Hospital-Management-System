<?php

require_once '../config/db.php';
require_once '../includes/init.php';

$login_error = '';
$login_notice = '';

if (is_logged_in()) {
    header('Location: ../admin/dashboard.php');
    exit;
}

if (isset($_GET['deleted'])) {
    $login_notice = 'Your account has been deleted. You can create a new one.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $login_error = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, password_hash FROM users WHERE email = ?');

        if ($stmt === false) {
            $login_error = 'Database error: could not prepare statement.';
        } else {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['user_email'] = $email;

                    header('Location: ../admin/dashboard.php');
                    exit;
                } else {
                    $login_error = 'Invalid email or password.';
                }
            } else {
                $login_error = 'Invalid email or password.';
            }
            $stmt->close();
        }
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HMS</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <h2>Welcome Back!</h2>
        <p class="subtitle">Login with your details to continue</p>

        <?php if (!empty($login_notice)): ?>
            <p class="message-success"><?php echo htmlspecialchars($login_notice); ?></p>
        <?php endif; ?>
        <?php if (!empty($login_error)): ?>
            <p class="message-error"><?php echo $login_error; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-primary">Login</button>
        </form>

        <p class="auth-link">Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</body>
</html>
