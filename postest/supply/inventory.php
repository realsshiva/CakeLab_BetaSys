<?php
$embedded = ($_GET['embedded'] ?? '') === '1' ? '&embedded=1' : '';
header('Location: /cl-test/postest/settings/pcat.php?view=inventory' . $embedded);
exit;