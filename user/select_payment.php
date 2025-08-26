<?php
require '../config/database.php';
include 'partials/header.php';

$invoice_kode = $_GET['invoice'] ?? '';
if (empty($invoice_kode)) {
    header('Location: month_payment.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM tagihan WHERE invoice_kode = ? AND siswa_id = ? AND status = 'Belum Lunas'");
$stmt->execute([$invoice_kode, $user['id']]);
$tagihan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tagihan) {
    // Redirect if invoice not found, already paid, or doesn't belong to user
    header('Location: month_payment.php');
    exit();
}

// Fetch Snap Token from our backend API
$api_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/../admin/api_get_invoice.php?invoice=' . $invoice_kode;
// Note: Using file_get_contents with cookies to pass the session
$options = [
    'http' => [
        'header' => 'Cookie: ' . $_SERVER['HTTP_COOKIE'] . "\r\n"
    ]
];
$context = stream_context_create($options);
$response = @file_get_contents($api_url, false, $context);
$snapToken = '';
if ($response) {
    $data = json_decode($response, true);
    if (isset($data['snap_token'])) {
        $snapToken = $data['snap_token'];
    }
}
?>
<title>Select Payment Method</title>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pb-24">
        <header class="mb-6">
            <a href="month_payment.php" class="text-cyan-600 hover:underline">&larr; Back to Payment History</a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">Select Payment Method</h1>
        </header>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="border-b pb-4 mb-4">
                <h2 class="text-lg font-semibold text-gray-700">Invoice Details</h2>
                <div class="flex justify-between mt-2">
                    <span class="text-gray-500">Invoice ID</span>
                    <span class="font-mono text-gray-800"><?php echo htmlspecialchars($tagihan['invoice_kode']); ?></span>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-gray-500">Total Amount</span>
                    <span class="font-bold text-xl text-gray-900">Rp <?php echo number_format($tagihan['jumlah'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-semibold text-gray-700">Choose a method:</h3>
                
                <?php if ($snapToken): ?>
                <!-- Midtrans Snap Payment -->
                <button id="pay-button" class="flex items-center justify-between w-full p-4 border rounded-lg hover:bg-gray-50 transition">
                    <div>
                        <p class="font-semibold">QRIS, Virtual Account, and more</p>
                        <p class="text-sm text-gray-500">Pay securely via Midtrans.</p>
                    </div>
                    <img src="https://docs.midtrans.com/asset/image/main/midtrans-logo.png" alt="Midtrans" class="h-6">
                </button>
                <?php else: ?>
                <div class="text-center text-red-500 bg-red-50 p-4 rounded-lg">
                    <p>Could not initialize payment gateway. Please contact administrator.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($snapToken): ?>
    <script type="text/javascript">
      document.getElementById('pay-button').onclick = function(){
        snap.pay('<?php echo $snapToken; ?>', {
          onSuccess: function(result){
            window.location.href = 'success_payment.php?invoice=<?php echo $invoice_kode; ?>';
          },
          onPending: function(result){
            alert("Waiting for your payment!");
            console.log(result);
          },
          onError: function(result){
            alert("Payment failed!");
            console.log(result);
          },
          onClose: function(){
            // User closed the popup without finishing the payment
          }
        })
      };
    </script>
    <?php endif; ?>
    <?php include 'partials/footer.php'; ?>
</body>
</html>
