<?php
require_once __DIR__ . '/modules/auth.php';
attempt_remember_login($pdo);
redirect(current_user() ? 'dashboard.php' : 'login.php');
