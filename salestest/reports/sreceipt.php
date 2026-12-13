<?php
// Receipt of a POS-Retail invoice for the Sales system (Transaction History > PoS-Retail > Print receipt).
// Same receipt as the POS (postest/includes/receipt_body.php), opened with the Sales sign-in.
require_once __DIR__ . '/../../invtest/includes/auth.php';
invtestRequireStaff();
require_once __DIR__ . '/../../invtest/includes/db.php';
define('CL_RECEIPT_ACCESS', true);
require __DIR__ . '/../../postest/includes/receipt_body.php';
