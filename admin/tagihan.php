<?php
$page_title = 'Manajemen Tagihan';
include 'partials/header.php';

// Handle Status Update
if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    if ($status == 'Lunas' || $status == 'Belum Lunas') {
        $stmt = $pdo->prepare("UPDATE tagihan SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $_SESSION['flash_message'] = "Status tagihan berhasil diperbarui.";
    }
    header("Location: tagihan.php");
    exit();
}

$tagihan_list = $pdo->query("
    SELECT tagihan.*, siswa.nama_lengkap 
    FROM tagihan 
    JOIN siswa ON tagihan.siswa_id = siswa.id 
    ORDER BY tagihan.tanggal_terbit DESC, tagihan.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<header class="bg-white shadow-sm p-4">
    <h1 class="text-2xl font-semibold text-gray-800">Manajemen Tagihan</h1>
</header>

<main class="flex-1 p-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Daftar Semua Tagihan</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Invoice #</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Tgl Terbit</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($tagihan_list)): ?>
                        <tr>
                            <td colspan="6" class="py-3 px-4 text-center text-gray-500">Belum ada tagihan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tagihan_list as $tagihan): ?>
                        <tr>
                            <td class="py-3 px-4 whitespace-nowrap font-mono text-sm"><?php echo htmlspecialchars($tagihan['invoice_kode']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo htmlspecialchars($tagihan['nama_lengkap']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">Rp <?php echo number_format($tagihan['jumlah'], 0, ',', '.'); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo date('d M Y', strtotime($tagihan['tanggal_terbit'])); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php echo $tagihan['status'] == 'Lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo htmlspecialchars($tagihan['status']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-4">
                                    <?php if ($tagihan['status'] == 'Belum Lunas'): ?>
                                        <a href="tagihan.php?action=update_status&id=<?php echo $tagihan['id']; ?>&status=Lunas" onclick="return confirm('Ubah status menjadi Lunas?')" class="text-green-600 hover:text-green-900" title="Tandai Lunas (Manual)">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
                                    <?php else: ?>
                                         <a href="tagihan.php?action=update_status&id=<?php echo $tagihan['id']; ?>&status=Belum Lunas" onclick="return confirm('Ubah status menjadi Belum Lunas?')" class="text-yellow-600 hover:text-yellow-900" title="Batal Lunas (Manual)">
                                            <i class="fas fa-times-circle"></i>
                                         </a>
                                    <?php endif; ?>
                                    <button data-id="<?php echo $tagihan['id']; ?>" class="download-pdf-btn text-red-600 hover:text-red-900" title="Download PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const { jsPDF } = window.jspdf;

    document.querySelectorAll('.download-pdf-btn').forEach(button => {
        button.addEventListener('click', function() {
            const invoiceId = this.dataset.id;
            const originalIcon = this.innerHTML;
            
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;

            fetch(`api_get_invoice.php?id=${invoiceId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }

                    const doc = new jsPDF({
                        orientation: 'p',
                        unit: 'mm',
                        format: 'a4'
                    });

                    // Helper function to format currency
                    const formatCurrency = (num) => {
                        return 'Rp ' + Number(num).toLocaleString('id-ID');
                    };
                    
                    // Helper function to format date
                    const formatDate = (dateString) => {
                        const options = { year: 'numeric', month: 'long', day: 'numeric' };
                        return new Date(dateString).toLocaleDateString('id-ID', options);
                    };

                    // --- PDF Content ---
                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(18);
                    doc.text('INVOICE', 105, 20, { align: 'center' });

                    doc.setFontSize(14);
                    doc.text('Lembaga Kursus XYZ', 14, 35);
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(10);
                    doc.text('Jl. Pendidikan No. 123, Jakarta', 14, 41);
                    doc.text('Telepon: (021) 123-4567 | Email: info@kursusxyz.com', 14, 46);
                    doc.setLineWidth(0.5);
                    doc.line(14, 50, 196, 50);

                    doc.setFontSize(11);
                    doc.setFont('helvetica', 'bold');
                    doc.text('Ditagihkan Kepada:', 14, 60);
                    doc.setFont('helvetica', 'normal');
                    doc.text(data.nama_lengkap, 14, 66);
                    doc.text(data.email, 14, 71);
                    doc.text(data.telepon, 14, 76);

                    doc.setFont('helvetica', 'bold');
                    doc.text('Invoice No.', 130, 60);
                    doc.setFont('helvetica', 'normal');
                    doc.text(`: ${data.invoice_kode}`, 155, 60);

                    doc.setFont('helvetica', 'bold');
                    doc.text('Tanggal Terbit', 130, 66);
                    doc.setFont('helvetica', 'normal');
                    doc.text(`: ${formatDate(data.tanggal_terbit)}`, 155, 66);
                    
                    doc.setFont('helvetica', 'bold');
                    doc.text('Status', 130, 72);
                    doc.setFont('helvetica', 'normal');
                    doc.text(`: ${data.status}`, 155, 72);

                    // Table Header
                    doc.setDrawColor(0);
                    doc.setFillColor(230, 230, 230);
                    doc.rect(14, 85, 140, 10, 'F');
                    doc.rect(154, 85, 42, 10, 'F');
                    doc.setFont('helvetica', 'bold');
                    doc.text('Deskripsi', 16, 91.5);
                    doc.text('Jumlah', 156, 91.5);

                    // Table Body
                    doc.rect(14, 95, 140, 10);
                    doc.rect(154, 95, 42, 10);
                    doc.setFont('helvetica', 'normal');
                    const deskripsi = `Biaya Kursus Bulan ke-${data.bulan_ke}`;
                    doc.text(deskripsi, 16, 101.5);
                    doc.text(formatCurrency(data.jumlah), 194, 101.5, { align: 'right' });

                    // Total
                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(14);
                    doc.setFillColor(230, 230, 230);
                    doc.rect(154, 110, 42, 10, 'F');
                    doc.text('TOTAL', 152, 116.5, { align: 'right' });
                    doc.text(formatCurrency(data.jumlah), 194, 116.5, { align: 'right' });

                    // Footer Notes
                    doc.setFont('helvetica', 'italic');
                    doc.setFontSize(10);
                    doc.text('Terima kasih atas pembayaran Anda.', 14, 140);
                    doc.text('Jika ada pertanyaan mengenai invoice ini, silakan hubungi kami.', 14, 145);
                    
                    doc.save(`invoice-${data.invoice_kode}.pdf`);
                })
                .catch(err => {
                    console.error('Failed to generate PDF:', err);
                    alert('Gagal membuat PDF. Silakan periksa konsol untuk detail.');
                })
                .finally(() => {
                    this.innerHTML = originalIcon;
                    this.disabled = false;
                });
        });
    });
});
</script>

<?php include 'partials/footer.php'; ?>
