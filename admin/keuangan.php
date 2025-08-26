
<?php
$page_title = 'Laporan Keuangan';
include 'partials/header.php';

// Fetch financial data from both tagihan and payments
$total_pendapatan_tagihan = $pdo->query("SELECT SUM(jumlah) FROM tagihan WHERE status = 'Lunas'")->fetchColumn() ?? 0;
$total_pendapatan_midtrans = $pdo->query("SELECT SUM(gross_amount) FROM payments WHERE transaction_status = 'paid'")->fetchColumn() ?? 0;
$total_pendapatan = $total_pendapatan_tagihan + $total_pendapatan_midtrans;

$total_tunggakan = $pdo->query("SELECT SUM(jumlah) FROM tagihan WHERE status = 'Belum Lunas'")->fetchColumn() ?? 0;
$total_pending_midtrans = $pdo->query("SELECT SUM(gross_amount) FROM payments WHERE transaction_status = 'pending'")->fetchColumn() ?? 0;
$total_tunggakan_all = $total_tunggakan + $total_pending_midtrans;

$total_transaksi_lunas = $pdo->query("SELECT COUNT(*) FROM tagihan WHERE status = 'Lunas'")->fetchColumn();
$total_transaksi_midtrans = $pdo->query("SELECT COUNT(*) FROM payments WHERE transaction_status = 'paid'")->fetchColumn();
$total_transaksi = $total_transaksi_lunas + $total_transaksi_midtrans;

// Fetch recent transactions from both sources
$recent_transactions = $pdo->query("
    (SELECT 
        'tagihan' as source,
        t.jumlah as amount, 
        t.tanggal_terbit as date, 
        s.nama_lengkap as name,
        t.invoice_kode as reference,
        'Manual' as payment_method
    FROM tagihan t
    JOIN siswa s ON t.siswa_id = s.id
    WHERE t.status = 'Lunas'
    )
    UNION ALL
    (SELECT 
        'payments' as source,
        p.gross_amount as amount,
        p.settlement_time as date,
        s.nama_lengkap as name,
        p.order_id as reference,
        COALESCE(p.payment_type, 'Midtrans') as payment_method
    FROM payments p
    JOIN siswa s ON p.student_id = s.id
    WHERE p.transaction_status = 'paid'
    )
    ORDER BY date DESC
    LIMIT 15
")->fetchAll(PDO::FETCH_ASSOC);

// Get payment summary by method
$payment_summary = $pdo->query("
    SELECT 
        COALESCE(payment_type, 'Manual') as method,
        COUNT(*) as count,
        SUM(gross_amount) as total
    FROM payments 
    WHERE transaction_status = 'paid'
    GROUP BY payment_type
    UNION ALL
    SELECT 
        'Manual' as method,
        COUNT(*) as count,
        SUM(jumlah) as total
    FROM tagihan 
    WHERE status = 'Lunas'
")->fetchAll(PDO::FETCH_ASSOC);
?>

<header class="bg-white shadow-sm p-4">
    <h1 class="text-2xl font-semibold text-gray-800">Laporan Keuangan</h1>
</header>

<main class="flex-1 p-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold text-green-600">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></p>
            <p class="text-xs text-gray-400 mt-1">Tagihan + Midtrans</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Total Tunggakan</p>
            <p class="text-2xl font-bold text-red-600">Rp <?php echo number_format($total_tunggakan_all, 0, ',', '.'); ?></p>
            <p class="text-xs text-gray-400 mt-1">Belum Lunas + Pending</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Total Transaksi Sukses</p>
            <p class="text-2xl font-bold text-blue-600"><?php echo $total_transaksi; ?></p>
            <p class="text-xs text-gray-400 mt-1">Manual + Otomatis</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Pendapatan Midtrans</p>
            <p class="text-2xl font-bold text-purple-600">Rp <?php echo number_format($total_pendapatan_midtrans, 0, ',', '.'); ?></p>
            <p class="text-xs text-gray-400 mt-1">Otomatis via Gateway</p>
        </div>
    </div>

    <!-- Payment Methods Summary -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-lg font-semibold mb-4">Ringkasan per Metode Pembayaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php 
            $method_totals = [];
            foreach ($payment_summary as $method) {
                $key = $method['method'] ?? 'Unknown';
                if (!isset($method_totals[$key])) {
                    $method_totals[$key] = ['count' => 0, 'total' => 0];
                }
                $method_totals[$key]['count'] += $method['count'];
                $method_totals[$key]['total'] += $method['total'];
            }
            
            foreach ($method_totals as $method => $data): 
            ?>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="font-semibold text-gray-700"><?php echo ucfirst($method); ?></p>
                <p class="text-lg font-bold text-gray-900"><?php echo $data['count']; ?> transaksi</p>
                <p class="text-sm text-gray-600">Rp <?php echo number_format($data['total'], 0, ',', '.'); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">15 Transaksi Terbaru (Manual + Midtrans)</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Referensi</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($recent_transactions)): ?>
                        <tr>
                            <td colspan="6" class="py-3 px-4 text-center text-gray-500">Belum ada transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_transactions as $transaksi): ?>
                        <tr>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo htmlspecialchars($transaksi['name']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap font-mono text-sm"><?php echo htmlspecialchars($transaksi['reference']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    <?php echo $transaksi['payment_method'] == 'Manual' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'; ?>">
                                    <?php echo htmlspecialchars($transaksi['payment_method']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">Rp <?php echo number_format($transaksi['amount'], 0, ',', '.'); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo date('d M Y H:i', strtotime($transaksi['date'])); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    <?php echo $transaksi['source'] == 'tagihan' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800'; ?>">
                                    <?php echo $transaksi['source'] == 'tagihan' ? 'Manual' : 'Midtrans'; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Manual Payment Approval Section -->
    <div class="bg-white p-6 rounded-lg shadow-md mt-6">
        <h3 class="text-lg font-semibold mb-4">Pembayaran Manual yang Perlu Persetujuan</h3>
        <?php
        $pending_manual = $pdo->query("
            SELECT p.order_id, p.gross_amount, s.nama_lengkap, p.created_at
            FROM payments p
            JOIN siswa s ON p.student_id = s.id
            WHERE p.transaction_status = 'pending' AND p.payment_type IS NULL
            ORDER BY p.created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (empty($pending_manual)): ?>
            <p class="text-gray-500">Tidak ada pembayaran manual yang perlu persetujuan.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                            <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                            <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($pending_manual as $payment): ?>
                        <tr>
                            <td class="py-3 px-4 whitespace-nowrap font-mono text-sm"><?php echo htmlspecialchars($payment['order_id']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo htmlspecialchars($payment['nama_lengkap']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">Rp <?php echo number_format($payment['gross_amount'], 0, ',', '.'); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo date('d M Y H:i', strtotime($payment['created_at'])); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <button onclick="approvePayment('<?php echo $payment['order_id']; ?>')" 
                                        class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                    Setujui
                                </button>
                                <button onclick="rejectPayment('<?php echo $payment['order_id']; ?>')" 
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 ml-2">
                                    Tolak
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function approvePayment(orderId) {
    if (confirm('Yakin ingin menyetujui pembayaran ini?')) {
        fetch('api_approve_payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                order_id: orderId,
                action: 'approve'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Pembayaran berhasil disetujui');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

function rejectPayment(orderId) {
    if (confirm('Yakin ingin menolak pembayaran ini?')) {
        fetch('api_approve_payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                order_id: orderId,
                action: 'reject'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Pembayaran berhasil ditolak');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}
</script>

<?php include 'partials/footer.php'; ?>
