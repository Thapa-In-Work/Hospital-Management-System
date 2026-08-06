<?php

require_login();

$pageTitle = $pageTitle ?? 'Administrator Panel';
$currentPage = $currentPage ?? 'dashboard';
$userEmail = current_user_email();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="profile-card">
                <i class="fas fa-user-circle"></i>
                <h4>Administrator</h4>
                <small><?php echo $userEmail; ?></small>
            </div>

            <a href="../auth/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Log Out</a>

            <nav>
                <a href="dashboard.php" class="nav-link<?php echo $currentPage === 'dashboard' ? ' active' : ''; ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="doctors.php" class="nav-link<?php echo $currentPage === 'doctors' ? ' active' : ''; ?>">
                    <i class="fas fa-user-md"></i> Doctors
                </a>
                <a href="patients.php" class="nav-link<?php echo $currentPage === 'patients' ? ' active' : ''; ?>">
                    <i class="fas fa-wheelchair"></i> Patients
                </a>
                <a href="settings.php" class="nav-link<?php echo $currentPage === 'settings' ? ' active' : ''; ?>">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>
        </aside>

        <main class="main-content">
