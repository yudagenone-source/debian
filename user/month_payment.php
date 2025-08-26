<?php
require '../config/database.php';
include 'partials/header.php';

// Fetch payment history for the user
$stmt = $pdo->prepare("SELECT * FROM tagihan WHERE siswa_id = ? ORDER BY tanggal_terbit DESC");
$stmt->execute([$user['id']]);
$tagihan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<title>Payment History</title>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pb-24">
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Payment History</h1>
            <p class="text-gray-500">View your monthly course bills.</p>
        </header>

        <div class="space-y-4">
            <?php if (empty($tagihan_list)): ?>
                <div class="text-center text-gray-500 py-16">
                    <p>No payment history found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($tagihan_list as $tagihan): ?>
                    <div class="bg-white rounded-lg shadow-md p-4 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-gray-800">Bill for Month #<?php echo htmlspecialchars($tagihan['bulan_ke']); ?></p>
                            <p class="text-sm text-gray-600">Invoice: <?php echo htmlspecialchars($tagihan['invoice_kode']); ?></p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">Rp <?php echo number_format($tagihan['jumlah'], 0, ',', '.'); ?></p>
                        </div>
                        <div>
                            <?php if ($tagihan['status'] == 'Lunas'): ?>
                                <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-200 rounded-full">Paid</span>
                            <?php else: ?>
                                <a href="select_payment.php?invoice=<?php echo $tagihan['invoice_kode']; ?>" class="px-4 py-2 text-sm font-medium text-white bg-cyan-600 rounded-lg hover:bg-cyan-700">
                                    Pay Now
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
</html>
