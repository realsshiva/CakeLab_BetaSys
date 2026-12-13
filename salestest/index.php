<?php
require_once __DIR__ . '/../invtest/includes/auth.php';
invtestRequireStaff();

header('Location: /cl-test/salestest/dashboard/dashboard.php');
exit;
