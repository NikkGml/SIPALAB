<?php
require_once __DIR__ . '/config/auth.php';

clear_auth_user();
set_flash('info', 'Anda telah keluar dari sistem.');
header('Location: /login');
exit;
