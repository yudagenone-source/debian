<?php
include 'partials/header.php';

$scanned_student_id = $_SESSION['scanned_student_id'] ?? null;
$scanned_student_name = $_SESSION['scanned_student_name'] ?? null;
$scan_success_message = $_SESSION['scan_success_message'] ?? null;

// Clear the message after displaying it
unset($_SESSION['scan_success_message']);
?>
<title>Dashboard Guru</title>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    

    <?php if ($scan_success_message): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-8" role="alert">
            <div class="flex">
                <div class="py-1"><i data-lucide="check-circle" class="h-6 w-6 text-green-500 mr-4"></i></div>
                <div>
                    <p class="font-bold">Sukses!</p>
                    <p class="text-sm"><?php echo htmlspecialchars($scan_success_message); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Card for QR Scan -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
            <div class="p-8">
                <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 mx-auto">
                    <i data-lucide="qr-code" class="h-8 w-8 text-indigo-600"></i>
                </div>
                <h3 class="mt-6 text-center text-xl font-bold text-gray-900">Absensi Siswa</h3>
                <p class="mt-2 text-center text-sm text-gray-600">Gunakan kamera untuk memindai QR code siswa dan mencatat kehadiran.</p>
                <div class="mt-8">
                    <a href="scan.php" class="block w-full text-center bg-indigo-600 text-white font-semibold py-3 px-4 rounded-lg hover:bg-indigo-700 transition-colors duration-300">
                        Mulai Pindai QR
                    </a>
                </div>
            </div>
        </div>

        <!-- Card for Streaming -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
            <div class="p-8">
                <div class="flex items-center justify-center h-16 w-16 rounded-full <?php echo $scanned_student_id ? 'bg-teal-100' : 'bg-gray-100'; ?> mx-auto">
                    <i data-lucide="video" class="h-8 w-8 <?php echo $scanned_student_id ? 'text-teal-600' : 'text-gray-400'; ?>"></i>
                </div>
                <h3 class="mt-6 text-center text-xl font-bold text-gray-900">Kelas Live Stream</h3>
                <?php if ($scanned_student_id): ?>
                    <p class="mt-2 text-center text-sm text-green-600 font-semibold">Siap untuk memulai kelas dengan <?php echo htmlspecialchars($scanned_student_name); ?>.</p>
                    <div class="mt-8">
                        <a href="stream.php" class="block w-full text-center bg-teal-500 text-white font-semibold py-3 px-4 rounded-lg hover:bg-teal-600 transition-colors duration-300">
                            Mulai Streaming Sekarang
                        </a>
                    </div>
                <?php else: ?>
                    <p class="mt-2 text-center text-sm text-gray-600">Pindai QR siswa terlebih dahulu untuk mengaktifkan tombol streaming.</p>
                    <div class="mt-8">
                        <button disabled class="block w-full text-center bg-gray-300 text-gray-500 font-semibold py-3 px-4 rounded-lg cursor-not-allowed">
                            Mulai Streaming
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
