<?php
$host = 'localhost';
$dbname = 'anastasya_vocal_arts';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Helper functions
function get_setting($pdo, $key) {
    $stmt = $pdo->prepare("SELECT server_key, client_key FROM midtrans_settings WHERE id = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($key === 'midtrans_server_key') {
        return $result['server_key'] ?? '';
    } elseif ($key === 'midtrans_client_key') {
        return $result['client_key'] ?? '';
    }
    return '';
}

function update_setting($pdo, $key, $value) {
    if ($key === 'midtrans_server_key') {
        $stmt = $pdo->prepare("UPDATE midtrans_settings SET server_key = ? WHERE id = 1");
    } elseif ($key === 'midtrans_client_key') {
        $stmt = $pdo->prepare("UPDATE midtrans_settings SET client_key = ? WHERE id = 1");
    }
    return $stmt->execute([$value]);
}

function get_promo_details($pdo, $kode_promo) {
    $stmt = $pdo->prepare("SELECT * FROM promo_codes WHERE kode_promo = ? AND status = 'aktif'");
    $stmt->execute([$kode_promo]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>