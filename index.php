<?php
require_once __DIR__ . '/config/auth.php';

if (current_user()) {
    header('Location: /dashboard');
} else {
    header('Location: /login');
}
exit;
