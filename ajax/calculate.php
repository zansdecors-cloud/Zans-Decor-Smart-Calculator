<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules/middleware.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Method tidak valid.'], 405);
}
if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    json_response(['status' => 'error', 'message' => 'Token CSRF tidak valid.'], 403);
}

$userId = (int) current_user()['id'];
$action = $_POST['action'] ?? '';

function save_history(PDO $pdo, int $userId, string $type, array $data): void
{
    $stmt = $pdo->prepare('INSERT INTO perhitungan (user_id, jenis_perhitungan, hasil_json) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $type, json_encode($data, JSON_UNESCAPED_UNICODE)]);
}

switch ($action) {
    case 'calculate_harga':
        $meterKain = (number_input('lebar') * number_input('tinggi')) / 10000;
        $modalKain = $meterKain * number_input('harga_modal');
        $totalModal = $modalKain + number_input('biaya_jahit') + number_input('biaya_ring') + number_input('biaya_packing');
        $biayaAdmin = $totalModal * (number_input('persen_admin') / 100);
        $profit = $totalModal * (number_input('persen_profit') / 100);
        $data = ['Meter Kain' => round($meterKain, 2), 'Modal Kain' => rupiah($modalKain), 'Total Modal' => rupiah($totalModal), 'Biaya Admin' => rupiah($biayaAdmin), 'Profit' => rupiah($profit), 'Harga Jual' => rupiah($totalModal + $biayaAdmin + $profit)];
        save_history($pdo, $userId, 'Harga Jual', $data);
        log_activity($pdo, $userId, 'Menghitung harga jual');
        json_response(['status' => 'success', 'data' => $data]);

    case 'calculate_iklan':
        $omset = number_input('omset');
        $biayaIklan = number_input('biaya_iklan');
        $totalModal = number_input('total_modal');
        $acos = $omset > 0 ? ($biayaIklan / $omset) * 100 : 0;
        $roas = $biayaIklan > 0 ? $omset / $biayaIklan : 0;
        $profit = $omset - $biayaIklan - $totalModal;
        $margin = $omset > 0 ? ($profit / $omset) * 100 : 0;
        $status = $acos < 10 ? 'Sangat Bagus' : ($acos <= 20 ? 'Bagus' : ($acos <= 30 ? 'Perlu Optimasi' : 'Rugi'));
        $namaProduk = trim(strip_tags($_POST['nama_produk'] ?? 'Produk Shopee'));
        $pdo->prepare('INSERT INTO iklan (user_id, nama_produk, harga_produk, jumlah_pesanan, omset, biaya_iklan, acos, roas, profit, margin) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([$userId, $namaProduk, number_input('harga_produk'), (int) number_input('jumlah_pesanan'), $omset, $biayaIklan, $acos, $roas, $profit, $margin]);
        $data = ['ACOS' => number_format($acos, 2) . '%', 'ROAS' => number_format($roas, 2) . 'x', 'Profit Bersih' => rupiah($profit), 'Margin Bersih' => number_format($margin, 2) . '%', 'Status Iklan' => $status];
        save_history($pdo, $userId, 'Iklan Shopee', $data + ['Nama Produk' => $namaProduk]);
        log_activity($pdo, $userId, 'Menghitung iklan Shopee');
        json_response(['status' => 'success', 'data' => $data]);

    case 'calculate_gorden':
        $lebarKain = number_input('lebar_jendela') * number_input('faktor');
        $jumlahRing = (int) ceil($lebarKain / 15);
        $meterKain = ($lebarKain * number_input('tinggi_jendela')) / 10000;
        $estimasi = $meterKain * number_input('harga_produksi');
        $data = ['Lebar Kain' => number_format($lebarKain, 2) . ' cm', 'Jumlah Ring' => $jumlahRing . ' pcs', 'Total Meter Kain' => number_format($meterKain, 2) . ' m²', 'Estimasi Harga Produksi' => rupiah($estimasi)];
        save_history($pdo, $userId, 'Kalkulator Gorden', $data);
        log_activity($pdo, $userId, 'Menghitung kebutuhan gorden');
        json_response(['status' => 'success', 'data' => $data]);

    case 'calculate_target':
        $targetBulanan = number_input('target_bulanan');
        $hargaRata = number_input('harga_rata_rata');
        $targetHarian = $targetBulanan / 30;
        $targetMingguan = $targetBulanan / 4;
        $pesananHarian = $hargaRata > 0 ? $targetHarian / $hargaRata : 0;
        $pdo->prepare('INSERT INTO target_penjualan (user_id, target_bulanan, harga_rata_rata, target_harian, target_mingguan, pesanan_harian) VALUES (?, ?, ?, ?, ?, ?)')->execute([$userId, $targetBulanan, $hargaRata, $targetHarian, $targetMingguan, $pesananHarian]);
        $data = ['Target Harian' => rupiah($targetHarian), 'Target Mingguan' => rupiah($targetMingguan), 'Pesanan Harian' => number_format($pesananHarian, 2) . ' pesanan'];
        save_history($pdo, $userId, 'Target Penjualan', $data);
        log_activity($pdo, $userId, 'Menghitung target penjualan');
        json_response(['status' => 'success', 'data' => $data]);

    default:
        json_response(['status' => 'error', 'message' => 'Action tidak tersedia.'], 400);
}
