<?php
require_once __DIR__ . '/../../invtest/includes/auth.php';
require_once __DIR__ . '/../../invtest/includes/account_menu.php';
require_once __DIR__ . '/../../assets/staff.php';
invtestRequireStaff();

// Sidebar for the Sales pages, drawn by clSidebar() (assets/staff.php).
$activePage = basename($_SERVER['PHP_SELF'] ?? '');
$salesNavItem = static fn(string $file, string $label, string $icon): array => [
    'label' => $label,
    'href' => '/cl-test/salestest/' . $file,
    'icon' => $icon,
    'active' => basename($file) === $activePage,
];

$salesNavItems = [
    $salesNavItem('dashboard/dashboard.php', 'Dashboard', 'dashboard'),
    $salesNavItem('reports/sreport.php', 'Sales Report', 'chart'),
    $salesNavItem('history/thistory.php', 'Transaction History', 'receipt'),
];
if ($_SESSION['invtest_user_role'] === 'owner') {
    $salesNavItems[] = $salesNavItem('accounts/accmgmt.php', 'Account Management', 'users');
}

clSidebar([
    'system' => 'sales',
    'label' => 'Sales navigation',
    'home' => '/cl-test/salestest/dashboard/dashboard.php',
    'items' => $salesNavItems,
    'user' => ['name' => $_SESSION['invtest_user_name'] ?? '', 'role' => $_SESSION['invtest_user_role'] ?? ''],
    'menu' => invtestAccountMenuItems(),
]);
