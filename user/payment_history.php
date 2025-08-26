
<?php
require '../config/database.php';
include 'partials/header.php';

// Fetch all payment history for the user - both registration and monthly
$stmt = $pdo->prepare("
    SELECT 
        'registration' as type,
        p.order_id as reference,
        p.gross_amount as amount,
        p.transaction_status as status,
        p.payment_type,
        p.transaction_time as date,
        'Pembayaran Pendaftaran' as description
    FROM payments p 
    WHERE p.student_id = ?
    
    UNION ALL
    
    SELECT 
        'monthly' as type,
        t.invoice_kode as reference,
        t.jumlah as amount,
        CASE 
            WHEN t.status = 'Lunas' THEN 'paid'
            ELSE 'pending'
        END as status,
        'Manual/Transfer' as payment_type,
        t.tanggal_terbit as date,
        CONCAT('Pembayaran Bulan ke-', t.bulan_ke) as description
    FROM tagihan t
    WHERE t.siswa_id = ?
    
    ORDER BY date DESC
");
$stmt->execute([$user['id'], $user['id']]);
$payment_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total paid
$total_paid = 0;
foreach ($payment_history as $payment) {
    if ($payment['status'] == 'paid' || $payment['status'] == 'settlement') {
        $total_paid += $payment['amount'];
    }
}

// Get pending bills count
$stmt_pending = $pdo->prepare("SELECT COUNT(*) FROM tagihan WHERE siswa_id = ? AND status = 'Belum Lunas'");
$stmt_pending->execute([$user['id']]);
$pending_bills = $stmt_pending->fetchColumn();
?>

<title>Payment History - AVA</title>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pb-24">
        <!-- Header -->
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Payment History</h1>
            <p class="text-gray-500">View all your payments and transactions</p>
        </header>

        <!-- Payment Summary Cards -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-4 rounded-lg text-white">
                <div class="text-sm opacity-90">Total Paid</div>
                <div class="text-xl font-bold">Rp <?php echo number_format($total_paid, 0, ',', '.'); ?></div>
            </div>
            <div class="bg-gradient-to-r from-orange-400 to-orange-600 p-4 rounded-lg text-white">
                <div class="text-sm opacity-90">Pending Bills</div>
                <div class="text-xl font-bold"><?php echo $pending_bills; ?> bills</div>
            </div>
        </div>

        <!-- Payment History List -->
        <div class="space-y-4">
            <?php if (empty($payment_history)): ?>
                <div class="text-center text-gray-500 py-16">
                    <div class="mb-4">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <p>No payment history found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($payment_history as $payment): ?>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <?php if ($payment['type'] == 'registration'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            Registration
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                            Monthly
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $status_class = '';
                                    $status_text = '';
                                    switch($payment['status']) {
                                        case 'paid':
                                        case 'settlement':
                                            $status_class = 'bg-green-100 text-green-800';
                                            $status_text = 'Paid';
                                            break;
                                        case 'pending':
                                            $status_class = 'bg-yellow-100 text-yellow-800';
                                            $status_text = 'Pending';
                                            break;
                                        case 'failed':
                                        case 'expired':
                                            $status_class = 'bg-red-100 text-red-800';
                                            $status_text = 'Failed';
                                            break;
                                        default:
                                            $status_class = 'bg-gray-100 text-gray-800';
                                            $status_text = ucfirst($payment['status']);
                                    }
                                    ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo $status_class; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </div>
                                
                                <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($payment['description']); ?></p>
                                <p class="text-sm text-gray-600">
                                    <?php echo htmlspecialchars($payment['reference']); ?>
                                    <?php if ($payment['payment_type']): ?>
                                        • <?php echo htmlspecialchars($payment['payment_type']); ?>
                                    <?php endif; ?>
                                </p>
                                <p class="text-xs text-gray-500">
                                    <?php echo date('d M Y, H:i', strtotime($payment['date'])); ?>
                                </p>
                            </div>
                            
                            <div class="text-right">
                                <p class="text-lg font-bold text-gray-900">
                                    Rp <?php echo number_format($payment['amount'], 0, ',', '.'); ?>
                                </p>
                                
                                <?php if ($payment['type'] == 'monthly' && $payment['status'] == 'pending'): ?>
                                    <a href="select_payment.php?invoice=<?php echo $payment['reference']; ?>" 
                                       class="mt-2 inline-block px-3 py-1 text-xs font-medium text-white bg-cyan-600 rounded hover:bg-cyan-700">
                                        Pay Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-4">
            <h3 class="text-lg font-semibold mb-3">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="month_payment.php" class="flex items-center justify-center p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Monthly Bills
                </a>
                <a href="dashboard.php" class="flex items-center justify-center p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5v10l4-2 4 2V5a2 2 0 00-2-2H10a2 2 0 00-2 2z"/>
                    </svg>
                    Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <?php include 'partials/footer.php'; ?>
</body>
</html>
