<?php
session_start();
require_once 'config/database.php';

// Check if registration was successful or if accessing via direct link
if (!isset($_SESSION['registration_success']) || !$_SESSION['registration_success']) {
    // If no session, try to get from URL parameters
    if (!isset($_GET['order_id'])) {
        header('Location: register.php');
        exit;
    }

    // Get payment details from order_id
    $order_id = $_GET['order_id'];
    $stmt = $pdo->prepare("
        SELECT p.*, s.nama_lengkap, s.id as student_id, pr.nama_promo 
        FROM payments p 
        JOIN siswa s ON p.student_id = s.id 
        LEFT JOIN promo_codes pr ON p.kode_promo = pr.kode_promo
        WHERE p.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $payment_data = $stmt->fetch();
    
    if (!$payment_data) {
        header('Location: register.php');
        exit;
    }
    
    // Set session data
    $_SESSION['order_id'] = $order_id;
    $_SESSION['student_id'] = $payment_data['student_id'];
    $_SESSION['student_name'] = $payment_data['nama_lengkap'];
    $_SESSION['gross_amount'] = $payment_data['gross_amount'];
    $_SESSION['promo_name'] = $payment_data['nama_promo'] ?? 'Default Package';
}

$order_id = $_SESSION['order_id'] ?? null;
$student_name = $_SESSION['student_name'] ?? 'Unknown';
$gross_amount = $_SESSION['gross_amount'] ?? 0;
$promo_name = $_SESSION['promo_name'] ?? 'Default Package';

// Get payment details
$stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ?");
$stmt->execute([$order_id]);
$payment = $stmt->fetch();

if (!$payment) {
    // Attempt to retrieve payment details if not found in session
    // This might happen if the user directly accesses the payment page
    // or if session data was lost.
    // In a real application, you might want to log this or show a more specific error.
    // For now, redirecting to registration as a fallback.
    header('Location: register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Anastasya Vocal Arts</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php 
    $stmt = $pdo->query("SELECT client_key FROM midtrans_settings WHERE id = 1");
    $client_key = $stmt->fetchColumn();
    echo $client_key ?: 'SB-Mid-client-Q-sik9HB-Mtgrfff'; 
    ?>"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Pembayaran Pendaftaran</h2>
                <p class="mt-2 text-sm text-gray-600">Selesaikan pembayaran untuk mengaktifkan akun Anda</p>
                
                <?php if (isset($_GET['error'])): ?>
                <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="font-semibold text-lg text-gray-800">Detail Pendaftaran</h3>
                        <p class="text-gray-600">Nama: <?php echo htmlspecialchars($student_name); ?></p>
                        <p class="text-gray-600">Paket: <?php echo htmlspecialchars($promo_name); ?></p>
                        <p class="text-gray-600">Order ID: <?php echo htmlspecialchars($order_id); ?></p>
                    </div>

                    <div class="border-b pb-4">
                        <h4 class="font-medium text-gray-800">Rincian Biaya</h4>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Biaya Kursus</span>
                            <span>Rp <?php echo number_format($payment['harga_kursus'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Biaya Pendaftaran</span>
                            <span>Rp <?php echo number_format($payment['biaya_pendaftaran'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between font-semibold text-lg border-t pt-2 mt-2">
                            <span>Total</span>
                            <span>Rp <?php echo number_format($gross_amount, 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <?php if ($payment['snap_token']): ?>
                    <button id="pay-button" class="w-full bg-indigo-600 text-white py-3 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                        Bayar Sekarang
                    </button>
                    <?php else: ?>
                    <div class="text-center text-red-600">
                        <p>Sistem pembayaran sedang tidak tersedia. Silakan hubungi admin.</p>
                    </div>
                    <?php endif; ?>

                    <div class="text-center text-sm text-gray-500 mt-4">
                        <p>Setelah pembayaran berhasil, Anda akan dapat login ke sistem.</p>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="index.php" class="text-indigo-600 hover:text-indigo-500">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <?php if ($payment['snap_token']): ?>
    <script type="text/javascript">
        const payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            snap.pay('<?php echo $payment['snap_token']; ?>', {
                onSuccess: function(result) {
                    alert('Pembayaran berhasil! Silakan login ke akun Anda.');
                    window.location.href = 'user/index.php';
                },
                onPending: function(result) {
                    alert('Pembayaran pending. Silakan selesaikan pembayaran Anda.');
                },
                onError: function(result) {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function() {
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>

<?php
// Clear session data after displaying
unset($_SESSION['registration_success']);
unset($_SESSION['student_id']);
unset($_SESSION['order_id']);
unset($_SESSION['student_name']);
unset($_SESSION['gross_amount']);
unset($_SESSION['promo_name']);
?>