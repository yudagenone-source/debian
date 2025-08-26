
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $kode_promo = $_POST['kode_promo'];
        $nama_promo = $_POST['nama_promo'];
        $harga_kursus = $_POST['harga_kursus'];
        $biaya_pendaftaran = $_POST['biaya_pendaftaran'];
        $deskripsi = $_POST['deskripsi'];
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("INSERT INTO promo_codes (kode_promo, nama_promo, harga_kursus, biaya_pendaftaran, deskripsi, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode_promo, $nama_promo, $harga_kursus, $biaya_pendaftaran, $deskripsi, $status]);
        $_SESSION['flash_message'] = "Promo berhasil ditambahkan.";
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $kode_promo = $_POST['kode_promo'];
        $nama_promo = $_POST['nama_promo'];
        $harga_kursus = $_POST['harga_kursus'];
        $biaya_pendaftaran = $_POST['biaya_pendaftaran'];
        $deskripsi = $_POST['deskripsi'];
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("UPDATE promo_codes SET kode_promo = ?, nama_promo = ?, harga_kursus = ?, biaya_pendaftaran = ?, deskripsi = ?, status = ? WHERE id = ?");
        $stmt->execute([$kode_promo, $nama_promo, $harga_kursus, $biaya_pendaftaran, $deskripsi, $status, $id]);
        $_SESSION['flash_message'] = "Promo berhasil diperbarui.";
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM promo_codes WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_message'] = "Promo berhasil dihapus.";
    }
    
    header("Location: promo.php");
    exit();
}

// Get all promos
$stmt = $pdo->query("SELECT * FROM promo_codes ORDER BY created_at DESC");
$promos = $stmt->fetchAll();

include 'partials/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Kelola Kode Promo</h1>
        <button onclick="openModal('add')" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Tambah Promo
        </button>
    </div>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Promo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Promo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Kursus</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Daftar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($promos as $promo): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <?php echo htmlspecialchars($promo['kode_promo']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <?php echo htmlspecialchars($promo['nama_promo']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp <?php echo number_format($promo['harga_kursus'], 0, ',', '.'); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp <?php echo number_format($promo['biaya_pendaftaran'], 0, ',', '.'); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $promo['status'] == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo ucfirst($promo['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="editPromo(<?php echo htmlspecialchars(json_encode($promo)); ?>)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                        <button onclick="deletePromo(<?php echo $promo['id']; ?>)" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="promoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
        <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="promoForm" method="POST">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 id="modalTitle" class="text-lg leading-6 font-medium text-gray-900 mb-4">Tambah Promo</h3>
                    
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="promoId">
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Promo</label>
                            <input type="text" name="kode_promo" id="kode_promo" required class="w-full p-2 border border-gray-300 rounded-md">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Promo</label>
                            <input type="text" name="nama_promo" id="nama_promo" required class="w-full p-2 border border-gray-300 rounded-md">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Kursus</label>
                            <input type="number" name="harga_kursus" id="harga_kursus" required class="w-full p-2 border border-gray-300 rounded-md">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Biaya Pendaftaran</label>
                            <input type="number" name="biaya_pendaftaran" id="biaya_pendaftaran" required class="w-full p-2 border border-gray-300 rounded-md" value="200000">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" id="status" class="w-full p-2 border border-gray-300 rounded-md">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non-aktif</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full p-2 border border-gray-300 rounded-md"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan
                    </button>
                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openModal(action) {
    document.getElementById('promoModal').classList.remove('hidden');
    document.getElementById('formAction').value = action;
    document.getElementById('modalTitle').textContent = action === 'add' ? 'Tambah Promo' : 'Edit Promo';
    
    if (action === 'add') {
        document.getElementById('promoForm').reset();
        document.getElementById('biaya_pendaftaran').value = '200000';
    }
}

function closeModal() {
    document.getElementById('promoModal').classList.add('hidden');
}

function editPromo(promo) {
    openModal('edit');
    document.getElementById('promoId').value = promo.id;
    document.getElementById('kode_promo').value = promo.kode_promo;
    document.getElementById('nama_promo').value = promo.nama_promo;
    document.getElementById('harga_kursus').value = promo.harga_kursus;
    document.getElementById('biaya_pendaftaran').value = promo.biaya_pendaftaran;
    document.getElementById('status').value = promo.status;
    document.getElementById('deskripsi').value = promo.deskripsi || '';
}

function deletePromo(id) {
    if (confirm('Apakah Anda yakin ingin menghapus promo ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'partials/footer.php'; ?>
