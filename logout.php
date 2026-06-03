<?php
require_once __DIR__ . '/modules/auth.php';
logout_user($pdo);
redirect('login.php');
