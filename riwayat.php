<?php
require_once __DIR__ . '/modules/middleware.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $pdo->prepare('DELETE FROM perhitungan WHERE id = ? AND user_id = ?')->execute([(int) $_POST['id'], current_user()['id']]);
    redirect('riwayat.php');
}
$pageTitle = 'Riwayat Perhitungan';
$where = ['p.user_id = ?']; $params = [current_user()['id']];
if (!empty($_GET['q'])) { $where[] = '(p.jenis_perhitungan LIKE ? OR p.hasil_json LIKE ?)'; $params[] = '%' . $_GET['q'] . '%'; $params[] = '%' . $_GET['q'] . '%'; }
if (!empty($_GET['start'])) { $where[] = 'DATE(p.created_at) >= ?'; $params[] = $_GET['start']; }
if (!empty($_GET['end'])) { $where[] = 'DATE(p.created_at) <= ?'; $params[] = $_GET['end']; }
$stmt = $pdo->prepare('SELECT p.*, u.nama FROM perhitungan p JOIN users u ON u.id=p.user_id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.created_at DESC LIMIT 300');
$stmt->execute($params); $rows = $stmt->fetchAll();
require __DIR__ . '/views/header.php';
?>
<div class="panel"><form class="row g-3 align-items-end mb-4" method="get"><div class="col-md-3"><label class="form-label">Cari</label><input class="form-control" name="q" value="<?= e($_GET['q'] ?? '') ?>"></div><div class="col-md-3"><label class="form-label">Tanggal Mulai</label><input class="form-control" type="date" name="start" value="<?= e($_GET['start'] ?? '') ?>"></div><div class="col-md-3"><label class="form-label">Tanggal Akhir</label><input class="form-control" type="date" name="end" value="<?= e($_GET['end'] ?? '') ?>"></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a class="btn btn-success" href="export-pdf.php?type=perhitungan&q=<?= urlencode($_GET['q'] ?? '') ?>&start=<?= urlencode($_GET['start'] ?? '') ?>&end=<?= urlencode($_GET['end'] ?? '') ?>">PDF</a></div></form><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Tanggal</th><th>Jenis</th><th>Hasil</th><th>User</th><th>Aksi</th></tr></thead><tbody><?php foreach ($rows as $row): $data = json_decode($row['hasil_json'], true) ?: []; ?><tr><td><?= e($row['created_at']) ?></td><td><span class="badge bg-primary"><?= e($row['jenis_perhitungan']) ?></span></td><td><?php foreach ($data as $k=>$v): ?><div><strong><?= e((string)$k) ?>:</strong> <?= e((string)$v) ?></div><?php endforeach; ?></td><td><?= e($row['nama']) ?></td><td><form method="post" class="delete-form"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__ . '/views/footer.php'; ?>
