<?php $user = current_user(); $activePage = basename($_SERVER['PHP_SELF']); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><i class="fa-solid fa-calculator"></i><span>Zans Decor Pro</span></div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link <?= $activePage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a class="nav-link <?= $activePage === 'kalkulator.php' ? 'active' : '' ?>" href="kalkulator.php"><i class="fa-solid fa-wand-magic-sparkles"></i> Kalkulator</a>
            <a class="nav-link <?= $activePage === 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
            <a class="nav-link <?= $activePage === 'profile.php' ? 'active' : '' ?>" href="profile.php"><i class="fa-solid fa-user-gear"></i> Profil</a>
            <a class="nav-link text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <nav class="topbar navbar navbar-expand-lg">
            <div class="container-fluid px-0">
                <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
                <div><h1 class="page-title mb-0"><?= e($pageTitle ?? 'Dashboard') ?></h1><small class="text-muted">Kelola kalkulasi harga, iklan, profit, dan target Zans Decor.</small></div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button class="btn btn-outline-primary" id="darkModeToggle" type="button"><i class="fa-solid fa-moon"></i> <span>Dark Mode</span></button>
                    <div class="user-pill"><i class="fa-solid fa-circle-user"></i><div><strong><?= e($user['nama'] ?? 'User') ?></strong><small><?= e($user['role'] ?? '-') ?></small></div></div>
                </div>
            </div>
        </nav>
        <div class="toast-container position-fixed top-0 end-0 p-3" id="toastArea"></div>
