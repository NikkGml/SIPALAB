<?php
require __DIR__ . '/includes/functions.php';
clearAuthSession();
header('Location: /login.php');
exit;
