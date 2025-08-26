<?php
// This file acts as a backend endpoint to generate the Midtrans Snap token.
header('Content-Type: application/json');
require '../config/database.php';
require '../vendor/autoload.php'; // Make sure you have installed Midtrans PHP library via Composer

session_start();

// Basic security check
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$invoice_kode = $_GET['invoice'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($invoice_kode)) {
    echo json_encode(['error' => 'Invoice code is required.']);
    exit;
}

// Fetch invoice and user details
$stmt = $pdo->prepare("
    SELECT t.invoice_kode, t.jumlah, s.nama_lengkap, s.email, s.telepon
    FROM tagihan t
    JOIN siswa s ON t.siswa_id = s.id
    WHERE t.invoice_kode = ? AND t.siswa_id = ? AND t.status = 'Belum Lunas'
");
$stmt->execute([$invoice_kode, $user_id]);
$invoice_details = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$invoice_details) {
    echo json_encode(['error' => 'Invoice not found or already paid.']);
    exit;
}

// Configure Midtrans
// Get keys from database
$stmt_midtrans = $pdo->query("SELECT nilai_pengaturan FROM pengaturan WHERE nama_pengaturan IN ('midtrans_server_key', 'midtrans_client_key') ORDER BY nama_pengaturan");
$midtrans_keys = $stmt_midtrans->fetchAll(PDO::FETCH_COLUMN);

$client_key = $midtrans_keys[0] ?? null;
$server_key = $midtrans_keys[1] ?? null;

if (!$server_key || !$client_key) {
    echo json_encode(['error' => 'Midtrans API keys are not configured in the admin panel.']);
    exit;
}

\Midtrans\Config::$serverKey = $server_key;
\Midtrans\Config::$isProduction = false; // Set to true for production
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// Prepare transaction details for Midtrans
$params = [
    'transaction_details' => [
        'order_id' => $invoice_details['invoice_kode'],
        'gross_amount' => (int)$invoice_details['jumlah'],
    ],
    'customer_details' => [
        'first_name' => $invoice_details['nama_lengkap'],
        'email' => $invoice_details['email'],
        'phone' => $invoice_details['telepon'],
    ],
    'enabled_payments' => [
        'gopay', 'shopeepay', 'qris',
        'bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va',
        'credit_card'
    ]
];

try {
    $snapToken = \Midtrans\Snap::getSnapToken($params);
    echo json_encode(['snap_token' => $snapToken]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to generate payment token: ' . $e->getMessage()]);
}
?>
