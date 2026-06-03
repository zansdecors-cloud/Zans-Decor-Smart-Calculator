<?php
require_once __DIR__ . '/modules/middleware.php';
require_login();
$pageTitle = 'Dashboard Analitik';
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalPerhitungan = (int) $pdo->query('SELECT COUNT(*) FROM perhitungan')->fetchColumn();
$summary = $pdo->query('SELECT COALESCE(SUM(profit),0) profit, COALESCE(SUM(omset),0) omset, COALESCE(SUM(biaya_iklan),0) biaya, COALESCE(AVG(NULLIF(acos,0)),0) acos, COALESCE(AVG(NULLIF(roas,0)),0) roas FROM iklan')->fetch();
$monthlyStmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') bulan, SUM(profit) profit, SUM(omset) omset, SUM(biaya_iklan) iklan FROM iklan GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY bulan ASC LIMIT 12");
$monthly = $monthlyStmt->fetchAll();
$labels = array_column($monthly, 'bulan');
require __DIR__ . '/views/header.php';
?>
<section class="row g-3 mb-4">
<?php
$cards = [
    ['Total User', $totalUsers, 'fa-users', 'primary'],
    ['Total Perhitungan', $totalPerhitungan, 'fa-calculator', 'success'],
    ['Total Profit', rupiah((float) $summary['profit']), 'fa-sack-dollar', 'warning'],
    ['Total Omset', rupiah((float) $summary['omset']), 'fa-store', 'primary'],
    ['Total Biaya Iklan', rupiah((float) $summary['biaya']), 'fa-bullhorn', 'danger'],
    ['ACOS Rata-rata', number_format((float) $summary['acos'], 2) . '%', 'fa-percent', 'warning'],
    ['ROAS Rata-rata', number_format((float) $summary['roas'], 2) . 'x', 'fa-arrow-trend-up', 'success'],
];
foreach ($cards as $card): ?>
    <div class="col-12 col-sm-6 col-xl-3"><div class="metric-card border-<?= e($card[3]) ?>"><div><span><?= e($card[0]) ?></span><strong><?= e((string) $card[1]) ?></strong></div><i class="fa-solid <?= e($card[2]) ?> text-<?= e($card[3]) ?>"></i></div></div>
<?php endforeach; ?>
</section>
<section class="row g-4">
    <div class="col-lg-6"><div class="panel"><h5>Grafik Profit Bulanan</h5><canvas id="profitChart" data-labels='<?= e(json_encode($labels)) ?>' data-values='<?= e(json_encode(array_map('floatval', array_column($monthly, 'profit')))) ?>'></canvas></div></div>
    <div class="col-lg-6"><div class="panel"><h5>Grafik Omset Bulanan</h5><canvas id="omsetChart" data-labels='<?= e(json_encode($labels)) ?>' data-values='<?= e(json_encode(array_map('floatval', array_column($monthly, 'omset')))) ?>'></canvas></div></div>
    <div class="col-12"><div class="panel"><h5>Grafik Iklan Bulanan</h5><canvas id="iklanChart" data-labels='<?= e(json_encode($labels)) ?>' data-values='<?= e(json_encode(array_map('floatval', array_column($monthly, 'iklan')))) ?>'></canvas></div></div>
</section>
<?php require __DIR__ . '/views/footer.php'; ?>
