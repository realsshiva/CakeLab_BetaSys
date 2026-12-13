<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/account_menu.php';
require_once __DIR__ . '/../../assets/staff.php';
invtestRequireLogin();

// Sidebar for the Inventory pages, drawn by clSidebar() (assets/staff.php).
// Pages reached from a menu entry (item list, recipe detail, queue, log) count as that entry.
$invtestNavPage = basename((string)($_SERVER['PHP_SELF'] ?? ''));
$invtestNavOwners = [
    'category.php' => 'category.php', 'item.php' => 'category.php', 'master.php' => 'category.php',
    'finishg.php' => 'finishg.php',
    'rcategory.php' => 'rcategory.php', 'ritem.php' => 'rcategory.php', 'rmaster.php' => 'rcategory.php',
    'prodform.php' => 'prodform.php', 'prodqueue.php' => 'prodform.php', 'prodlog.php' => 'prodform.php',
];
$invtestNavActive = $invtestNavOwners[$invtestNavPage] ?? $invtestNavPage;
$invtestNavItem = static fn(string $file, string $label): array => [
    'label' => $label,
    'href' => '/cl-test/invtest/' . $file,
    'active' => basename($file) === $invtestNavActive,
];

$invtestNavItems = [
    $invtestNavItem('dashboard/dashboard.php', 'Dashboard') + ['icon' => 'dashboard'],
    ['label' => 'Inventory', 'icon' => 'box', 'children' => [
        $invtestNavItem('ingredients/category.php', 'Raw Ingredients'),
        $invtestNavItem('finished/finishg.php', 'Finished Goods'),
    ]],
    ['label' => 'Operations', 'icon' => 'whisk', 'children' => [
        $invtestNavItem('recipes/rcategory.php', 'Recipes'),
        $invtestNavItem('production/prodform.php', 'Production'),
    ]],
    ['label' => 'Records', 'icon' => 'clipboard', 'children' => [
        $invtestNavItem('records/dispatchlog.php', 'Dispatch Log'),
        $invtestNavItem('records/waste.php', 'Waste Log'),
        $invtestNavItem('records/history.php', 'History'),
    ]],
];
if ($_SESSION['invtest_user_role'] === 'owner') {
    $invtestNavItems[] = $invtestNavItem('accounts/accmgmt.php', 'Account Management') + ['icon' => 'users'];
}

clSidebar([
    'system' => 'inventory',
    'label' => 'Inventory navigation',
    'home' => '/cl-test/invtest/dashboard/dashboard.php',
    'items' => $invtestNavItems,
    'user' => ['name' => $_SESSION['invtest_user_name'] ?? '', 'role' => $_SESSION['invtest_user_role'] ?? ''],
    'menu' => invtestAccountMenuItems(),
]);
