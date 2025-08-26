<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div id="sidebar" class="bg-gray-800 text-gray-300 w-64 min-h-screen flex-shrink-0">
    <div class="p-4 border-b border-gray-700">
        <h2 class="text-2xl font-bold text-white">Admin Area</h2>
    </div>
    <nav class="mt-4">
        <a href="dashboard.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'dashboard.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
        </a>
        <a href="jadwal.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo in_array($current_page, ['jadwal.php', 'jadwal_form.php']) ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-calendar-alt mr-3"></i> Jadwal
        </a>
        <a href="jadwal_calendar.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'jadwal_calendar.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-calendar-check mr-3"></i> Kalender Jadwal
        </a>
        <a href="siswa.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo in_array($current_page, ['siswa.php', 'siswa_form.php']) ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-users mr-3"></i> Siswa
        </a>
        <a href="pendaftar.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'pendaftar.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-user-plus mr-3"></i> Pendaftar Baru
        </a>
        <a href="ijin_siswa.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'ijin_siswa.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-user-clock mr-3"></i> Ijin Siswa
        </a>
        <a href="tagihan.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'tagihan.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-file-invoice-dollar mr-3"></i> Tagihan
        </a>
        <a href="keuangan.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'keuangan.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-chart-line mr-3"></i> Laporan Keuangan
        </a>
        <a href="ebook.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo in_array($current_page, ['ebook.php', 'ebook_form.php']) ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-book mr-3"></i> E-Book
        </a>
        <a href="kirim_notifikasi.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'kirim_notifikasi.php' ? 'bg-gray-700 text-white' : ''; ?>">
            <i class="fas fa-paper-plane mr-3"></i> Kirim Notifikasi
        </a>

        <div class="mt-4 pt-4 border-t border-gray-700">
            <h3 class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengaturan</h3>
            <a href="pengaturan_midtrans.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'pengaturan_midtrans.php' ? 'bg-gray-700 text-white' : ''; ?>">
                <i class="fas fa-key mr-3"></i> API Midtrans
            </a>
            <a href="promo.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'promo.php' ? 'bg-gray-700 text-white' : ''; ?>">
                <i class="fas fa-tags mr-3"></i> Kode Promo
            </a>
            <a href="pwa_settings.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo $current_page == 'pwa_settings.php' ? 'bg-gray-700 text-white' : ''; ?>">
                <i class="fas fa-mobile-alt mr-3"></i> Pengaturan PWA
            </a>
        </div>

        <div class="absolute bottom-0 w-full">
             <a href="logout.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-red-600 hover:text-white">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </a>
        </div>
    </nav>
</div>