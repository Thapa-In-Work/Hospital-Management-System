<?php

require_once '../includes/init.php';
require_once '../config/db.php';

require_login();

$pageTitle = 'Settings';
$currentPage = 'settings';

$success = '';
$error = '';

$user_id = (int)$_SESSION['user_id'];

// Fetch current account details
$account = ['id' => $user_id, 'email' => '', 'created_at' => ''];
$stmt = $conn->prepare('SELECT id, email, created_at FROM users WHERE id = ?');
if ($stmt) {
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $account = $result->fetch_assoc();
    }
    $stmt->close();
}

// ---------- HANDLE POST REQUESTS ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Update email address
    if ($action === 'update_email') {
        $new_email = trim($_POST['email'] ?? '');

        if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $check = $conn->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
            $check->bind_param('si', $new_email, $user_id);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = 'That email address is already in use.';
            } else {
                $update = $conn->prepare('UPDATE users SET email = ? WHERE id = ?');
                $update->bind_param('si', $new_email, $user_id);

                if ($update->execute()) {
                    $_SESSION['user_email'] = $new_email;
                    $account['email'] = $new_email;
                    $success = 'Email address updated successfully.';
                } else {
                    $error = 'Failed to update email. Please try again.';
                }
                $update->close();
            }
            $check->close();
        }
    }

    // Change password
    if ($action === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'All password fields are required.';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters long.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match.';
        } else {
            $stmt = $conn->prepare('SELECT password_hash FROM users WHERE id = ?');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if (!password_verify($current_password, $user['password_hash'])) {
                $error = 'Current password is incorrect.';
            } else {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $conn->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                $update->bind_param('si', $new_hash, $user_id);

                if ($update->execute()) {
                    $success = 'Password changed successfully.';
                } else {
                    $error = 'Failed to change password. Please try again.';
                }
                $update->close();
            }
        }
    }

    // Delete account
    if ($action === 'delete_account') {
        $confirm_password = $_POST['confirm_password'] ?? '';

        $stmt = $conn->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (empty($confirm_password) || !password_verify($confirm_password, $user['password_hash'])) {
            $error = 'Password is required to delete the account.';
        } else {
            $delete = $conn->prepare('DELETE FROM users WHERE id = ?');
            $delete->bind_param('i', $user_id);

            if ($delete->execute()) {
                $_SESSION = [];
                session_destroy();
                header('Location: ../auth/login.php?deleted=1');
                exit;
            } else {
                $error = 'Failed to delete account. Please try again.';
            }
            $delete->close();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="section-header">
    <h2>Settings</h2>
    <p>Manage your account preferences and security.</p>
</div>

<?php if (!empty($success)): ?>
    <p class="message-success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="message-error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<div class="settings-grid">

    <div class="settings-card">
        <i class="fas fa-user-cog"></i>
        <div class="settings-card-body">
            <h4>Account Details</h4>
            <p>Update the email address associated with your account.</p>
            <form action="settings.php" method="POST" class="settings-form">
                <input type="hidden" name="action" value="update_email">
                <input type="email" name="email" value="<?php echo htmlspecialchars($account['email']); ?>" required>
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update Email</button>
            </form>
        </div>
    </div>

    <div class="settings-card">
        <i class="fas fa-lock"></i>
        <div class="settings-card-body">
            <h4>Change Password</h4>
            <p>Set a new password for your account.</p>
            <form action="settings.php" method="POST" class="settings-form">
                <input type="hidden" name="action" value="change_password">
                <input type="password" name="current_password" placeholder="Current password" required>
                <input type="password" name="new_password" placeholder="New password (min 6 chars)" required>
                <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                <button type="submit" class="btn-primary"><i class="fas fa-key"></i> Change Password</button>
            </form>
        </div>
    </div>

    <div class="settings-card danger">
        <i class="fas fa-trash-alt"></i>
        <div class="settings-card-body">
            <h4>Delete Account</h4>
            <p>Permanently remove your account. This cannot be undone.</p>
            <form action="settings.php" method="POST" class="settings-form"
                  onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
                <input type="hidden" name="action" value="delete_account">
                <input type="password" name="confirm_password" placeholder="Enter your password to confirm" required>
                <button type="submit" class="btn-danger"><i class="fas fa-trash"></i> Delete Account</button>
            </form>
        </div>
    </div>

</div>

<?php
require_once '../includes/footer.php';
mysqli_close($conn);
?>
