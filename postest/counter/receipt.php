<?php
require_once __DIR__ . '/../includes/pos_auth.php';
posRequireLogin(true);
define('CL_RECEIPT_ACCESS', true);
require __DIR__ . '/../includes/receipt_body.php';
