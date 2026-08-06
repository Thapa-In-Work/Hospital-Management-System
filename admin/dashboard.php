<?php

require_once '../includes/init.php';
require_once '../config/db.php';

require_login();

$pageTitle = 'Administrator Dashboard';
$currentPage = 'dashboard';

$doctorCount = 0;
$patientCount = 0;
$latestDoctors = [];
$latestPatients = [];

$result_doctors = mysqli_query($conn, 'SELECT COUNT(id) AS total FROM doctors');
if ($result_doctors) {
    $doctorCount = (int)mysqli_fetch_assoc($result_doctors)['total'];
}

$result_patients = mysqli_query($conn, 'SELECT COUNT(id) AS total FROM patients');
if ($result_patients) {
    $patientCount = (int)mysqli_fetch_assoc($result_patients)['total'];
}

$result_latest_doctors = mysqli_query($conn, 'SELECT id, name, department, shift FROM doctors ORDER BY id DESC LIMIT 5');
if ($result_latest_doctors) {
    while ($row = $result_latest_doctors->fetch_assoc()) {
        $latestDoctors[] = $row;
    }
}

$result_latest_patients = mysqli_query($conn, 'SELECT id, name, age, cause FROM patients ORDER BY id DESC LIMIT 5');
if ($result_latest_patients) {
    while ($row = $result_latest_patients->fetch_assoc()) {
        $latestPatients[] = $row;
    }
}

require_once '../includes/header.php';
?>

<div class="dashboard-header-container">
    <h2>Administrator Dashboard</h2>

    <div class="date-display-card">
        <div class="date-info">
            <small>Today's Date</small>
            <p><?php echo date('Y-m-d'); ?></p>
        </div>
        <i class="fas fa-calendar-alt"></i>
    </div>
</div>

<p class="status-header">Status</p>

<div class="status-cards-container">
    <div class="status-card">
        <h3><?php echo $doctorCount; ?></h3>
        <p>Total Doctors</p>
    </div>
    <div class="status-card">
        <h3><?php echo $patientCount; ?></h3>
        <p>Total Patients</p>
    </div>
</div>

<p class="status-header">Latest Registrations</p>

<div class="content-blocks-container">

    <div class="content-block-wrapper">
        <p class="content-block-header">Latest Registered Doctors</p>
        <div class="content-block">
            <?php if (empty($latestDoctors)): ?>
                <p>No doctors registered yet.</p>
            <?php else: ?>
                <ul class="recent-list">
                    <?php foreach ($latestDoctors as $doctor): ?>
                        <li>
                            <span class="recent-name"><?php echo htmlspecialchars($doctor['name']); ?></span>
                            <span class="recent-meta"><?php echo htmlspecialchars($doctor['department']); ?> &middot; <?php echo htmlspecialchars($doctor['shift']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a href="doctors.php" class="btn-primary-go">Go to Doctors Page</a>
        </div>
    </div>

    <div class="content-block-wrapper">
        <p class="content-block-header">Latest Registered Patients</p>
        <div class="content-block">
            <?php if (empty($latestPatients)): ?>
                <p>No patients registered yet.</p>
            <?php else: ?>
                <ul class="recent-list">
                    <?php foreach ($latestPatients as $patient): ?>
                        <li>
                            <span class="recent-name"><?php echo htmlspecialchars($patient['name']); ?></span>
                            <span class="recent-meta"><?php echo htmlspecialchars($patient['cause']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a href="patients.php" class="btn-primary-go">Go to Patients Page</a>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
