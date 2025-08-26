
<?php
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_promo = $_POST['kode_promo'] ?? '';
    
    if (empty($kode_promo)) {
        echo json_encode(['valid' => false, 'message' => 'Kode promo tidak boleh kosong']);
        exit;
    }
    
    $promo = get_promo_details($pdo, $kode_promo);
    
    if ($promo) {
        $total = $promo['harga_kursus'] + $promo['biaya_pendaftaran'];
        echo json_encode([
            'valid' => true,
            'nama_promo' => $promo['nama_promo'],
            'harga_kursus' => $promo['harga_kursus'],
            'biaya_pendaftaran' => $promo['biaya_pendaftaran'],
            'total' => $total,
            'total_formatted' => number_format($total, 0, ',', '.')
        ]);
    } else {
        echo json_encode(['valid' => false, 'message' => 'Kode promo tidak valid atau sudah tidak aktif']);
    }
} else {
    echo json_encode(['valid' => false, 'message' => 'Method not allowed']);
}
?>
