<?php
$page_title = 'Dashboard';
include 'partials/header.php';

// Fetching stats
$total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$jadwal_aktif = $pdo->query("SELECT COUNT(*) FROM jadwal")->fetchColumn();
$total_pendapatan = $pdo->query("SELECT SUM(jumlah) FROM tagihan WHERE status = 'Lunas'")->fetchColumn();
$tagihan_belum_lunas = $pdo->query("SELECT COUNT(*) FROM tagihan WHERE status = 'Belum Lunas'")->fetchColumn();
$pendaftar_baru = $pdo->query("SELECT COUNT(*) FROM siswa WHERE tanggal_pendaftaran >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
?>

<header class="bg-white shadow-sm p-4">
    <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
</header>

<main class="flex-1 p-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Siswa -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                        <dd class="text-lg font-medium text-gray-900"><?php echo $total_siswa; ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Total Guru -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Guru</dt>
                        <dd class="text-lg font-medium text-gray-900"><?php echo $total_guru; ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Total Jadwal -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Jadwal</dt>
                        <dd class="text-lg font-medium text-gray-900"><?php echo $total_jadwal; ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Pendaftar Baru -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Pendaftar Baru (7 Hari)</dt>
                        <dd class="text-lg font-medium text-gray-900"><?php echo $pendaftar_baru; ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Siswa Baru Terdaftar</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="py-2 px-4 text-left text-xs font-medium text-gray-500 uppercase">Tgl Mulai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($recent_siswa)): ?>
                        <tr>
                            <td colspan="3" class="py-3 px-4 text-center text-gray-500">Belum ada siswa terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_siswa as $siswa): ?>
                        <tr>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo htmlspecialchars($siswa['email']); ?></td>
                            <td class="py-3 px-4 whitespace-nowrap"><?php echo date('d M Y', strtotime($siswa['tanggal_mulai'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'partials/footer.php'; ?>