<?php
require_once __DIR__ . '/../includes/pos_auth.php';
posRequireLogin();

if (posIsOwner()) {
	header('Location: /cl-test/postest/accounts/paccmgmt.php');
	exit;
}
if (posIsManager()) {
	header('Location: /cl-test/postest/records/records.php');
	exit;
}

header('Location: /cl-test/postest/counter/counter.php');
exit;