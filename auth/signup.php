<?php

require_once '../config/db.php';
require_once '../includes/init.php';

$signup_error = '';
$signup_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($email) || empty($password) || empty($confirm_password)) {
        $signup_error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm_password) {
        $signup_error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $signup_error = 'Password must be at least 6 characters long.';
    } else {
        $check_stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');

        if ($check_stmt === false) {
            $signup_error = 'Database error: could not prepare statement.';
        } else {
            $check_stmt->bind_param('s', $email);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $signup_error = 'This email is already registered.';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $conn->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');

                if ($insert_stmt === false) {
                    $signup_error = 'Database error: could not prepare statement.';
                } else {
                    $insert_stmt->bind_param('ss', $email, $password_hash);

                    if ($insert_stmt->execute()) {
                        $signup_success = "Registration successful! You can now <a href='login.php'>log in</a>.";
                        unset($_POST['email']);
                    } else {
                        $signup_error = 'Something went wrong. Please try again later.';
                    }
                    $insert_stmt->close();
                }
            }
            $check_stmt->close();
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
    <title>Sign Up - HMS</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <h2>Sign Up</h2>
        <p class="subtitle">Create your account to get started</p>

        <?php if (!empty($signup_error)): ?>
            <p class="message-error"><?php echo $signup_error; ?></p>
        <?php endif; ?>
        <?php if (!empty($signup_success)): ?>
            <p class="message-success"><?php echo $signup_success; ?></p>
        <?php endif; ?>

        <form action="signup.php" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn-primary">Sign Up</button>
        </form>

        <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
