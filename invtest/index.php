<?php
require_once __DIR__ . '/includes/auth.php';

if (isset($_SESSION['invtest_user_role'])) {
    header('Location: /cl-test/invtest/dashboard/dashboard.php');
} else {
    header('Location: /cl-test/invtest/login/invlogin.php');
}
exit;
