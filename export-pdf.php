<?php
declare(strict_types=1);

require_once __DIR__ . '/modules/middleware.php';
require_login();

$allowedTypes = ['perhitungan', 'iklan', 'profit', 'omset'];
$type = in_array($_GET['type'] ?? 'perhitungan', $allowedTypes, true) ? $_GET['type'] : 'perhitungan';
$title = 'Laporan ' . ucwords(str_replace('_', ' ', $type));
$rows = [];

if (in_array($type, ['iklan', 'profit', 'omset'], true)) {
    $stmt = $pdo->prepare('SELECT * FROM iklan WHERE user_id = ? ORDER BY created_at DESC LIMIT 500');
    $stmt->execute([current_user()['id']]);
    $rows = $stmt->fetchAll();
} else {
    $where = ['user_id = ?'];
    $params = [current_user()['id']];

    if (!empty($_GET['q'])) {
        $where[] = '(jenis_perhitungan LIKE ? OR hasil_json LIKE ?)';
        $params[] = '%' . $_GET['q'] . '%';
        $params[] = '%' . $_GET['q'] . '%';
    }

    if (!empty($_GET['start'])) {
        $where[] = 'DATE(created_at) >= ?';
        $params[] = $_GET['start'];
    }

    if (!empty($_GET['end'])) {
        $where[] = 'DATE(created_at) <= ?';
        $params[] = $_GET['end'];
    }

    $stmt = $pdo->prepare('SELECT * FROM perhitungan WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT 500');
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
}

ob_start();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #111; }
        h1 { font-size: 22px; }
        .meta { color: #555; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
        th { background: #0D6EFD; color: #fff; }
    </style>
</head>
<body>
<h1><?= e($title) ?></h1>
<div class="meta">Zans Decor Smart Calculator Pro - <?= date('d/m/Y H:i') ?></div>
<table>
    <thead>
    <tr>
        <?php if (in_array($type, ['iklan', 'profit', 'omset'], true)): ?>
            <th>Tanggal</th><th>Produk</th><th>Omset</th><th>Biaya Iklan</th><th>ACOS</th><th>ROAS</th><th>Profit</th><th>Margin</th>
        <?php else: ?>
            <th>Tanggal</th><th>Jenis</th><th>Hasil</th>
        <?php endif; ?>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <?php if (in_array($type, ['iklan', 'profit', 'omset'], true)): ?>
                <td><?= e($row['created_at']) ?></td>
                <td><?= e($row['nama_produk']) ?></td>
                <td><?= rupiah((float) $row['omset']) ?></td>
                <td><?= rupiah((float) $row['biaya_iklan']) ?></td>
                <td><?= number_format((float) $row['acos'], 2) ?>%</td>
                <td><?= number_format((float) $row['roas'], 2) ?>x</td>
                <td><?= rupiah((float) $row['profit']) ?></td>
                <td><?= number_format((float) $row['margin'], 2) ?>%</td>
            <?php else: $data = json_decode($row['hasil_json'], true) ?: []; ?>
                <td><?= e($row['created_at']) ?></td>
                <td><?= e($row['jenis_perhitungan']) ?></td>
                <td>
                    <?php foreach ($data as $key => $value): ?>
                        <div><strong><?= e($key) ?>:</strong> <?= e($value) ?></div>
                    <?php endforeach; ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
<?php
$html = ob_get_clean();
$autoload = __DIR__ . '/vendor/autoload.php';

if (file_exists($autoload)) {
    require_once $autoload;

    if (class_exists('Dompdf\\Dompdf')) {
        $dompdf = new Dompdf\Dompdf(['isRemoteEnabled' => true]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream(strtolower(str_replace(' ', '-', $title)) . '.pdf');
        exit;
    }
}

header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan-zans-decor.html"');
echo $html;
