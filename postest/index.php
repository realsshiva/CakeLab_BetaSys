<?php
// The POS folder itself (/cl-test/postest/) opens the POS sign-in; a signed-in user is sent on from there.
header('Location: /cl-test/postest/login/plogin.php');
exit;
