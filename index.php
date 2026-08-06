<?php

require_once 'includes/init.php';

if (is_logged_in()) {
    header('Location: admin/dashboard.php');
    exit;
}

header('Location: auth/login.php');
exit;
