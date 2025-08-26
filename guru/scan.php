
<?php
$page_title = 'Scan QR - Absensi';
include 'partials/header.php';

$student_id = $_GET['student_id'] ?? null;
$schedule_id = $_GET['schedule_id'] ?? null;

if (!$student_id || !$schedule_id) {
    header('Location: dashboard.php');
    exit;
}

// Get student and schedule info
$stmt = $pdo->prepare("
    SELECT s.*, j.hari, j.jam_mulai, j.jam_selesai 
    FROM siswa s 
    JOIN jadwal j ON s.jadwal_id = j.id 
    WHERE s.id = ? AND j.id = ?
");
$stmt->execute([$student_id, $schedule_id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: dashboard.php');
    exit;
}

// Check if there's an active session today
$today = date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT * FROM student_progress 
    WHERE siswa_id = ? AND session_date = ? 
    ORDER BY created_at DESC LIMIT 1
");
$stmt->execute([$student_id, $today]);
$current_session = $stmt->fetch();

// Handle check-in
if ($_POST['action'] === 'checkin' && !$current_session) {
    $stmt = $pdo->prepare("
        INSERT INTO student_progress (siswa_id, session_date, session_time, checkin_time, status) 
        VALUES (?, ?, ?, NOW(), 'in_progress')
    ");
    $stmt->execute([$student_id, $today, date('H:i:s')]);
    
    // Also update absensi table
    $stmt = $pdo->prepare("
        INSERT INTO absensi (siswa_id, tanggal, waktu, keterangan) 
        VALUES (?, ?, ?, 'Hadir')
        ON DUPLICATE KEY UPDATE waktu = VALUES(waktu), keterangan = VALUES(keterangan)
    ");
    $stmt->execute([$student_id, $today, date('H:i:s')]);
    
    $_SESSION['success'] = 'Student checked in successfully!';
    header('Location: scan.php?student_id=' . $student_id . '&schedule_id=' . $schedule_id);
    exit;
}

// Handle check-out with evaluation
if ($_POST['action'] === 'checkout' && $current_session) {
    $nilai_teknik = $_POST['nilai_teknik'] ?? null;
    $nilai_pitch = $_POST['nilai_pitch'] ?? null;
    $nilai_rhythm = $_POST['nilai_rhythm'] ?? null;
    $nilai_expression = $_POST['nilai_expression'] ?? null;
    $keterangan = $_POST['keterangan'] ?? '';
    
    $stmt = $pdo->prepare("
        UPDATE student_progress 
        SET checkout_time = NOW(), 
            nilai_teknik = ?, 
            nilai_pitch = ?, 
            nilai_rhythm = ?, 
            nilai_expression = ?, 
            keterangan = ?, 
            status = 'completed' 
        WHERE id = ?
    ");
    $stmt->execute([$nilai_teknik, $nilai_pitch, $nilai_rhythm, $nilai_expression, $keterangan, $current_session['id']]);
    
    $_SESSION['success'] = 'Session completed successfully!';
    header('Location: dashboard.php');
    exit;
}
?>

<header class="bg-white shadow-sm p-4">
    <h1 class="text-2xl font-semibold text-gray-800">Scan QR - Absensi</h1>
</header>

<main class="flex-1 p-6">
    <div class="max-w-2xl mx-auto">
        <!-- Student Info Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center space-x-4">
                <?php if ($student['foto_profil']): ?>
                    <img src="../uploads/profil/<?php echo htmlspecialchars($student['foto_profil']); ?>" 
                         alt="Profile" class="w-16 h-16 rounded-full object-cover">
                <?php else: ?>
                    <div class="w-16 h-16 rounded-full bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-user text-gray-600 text-2xl"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <h3 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($student['nama_lengkap']); ?></h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($student['hari']); ?> | <?php echo date('H:i', strtotime($student['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($student['jam_selesai'])); ?></p>
                    <p class="text-sm text-gray-500">Today: <?php echo date('d F Y'); ?></p>
                </div>
            </div>
        </div>

        <!-- Session Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Sesi</h3>
            
            <?php if (!$current_session): ?>
                <!-- Check-in Form -->
                <div class="text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-qrcode text-green-600 text-3xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800 mb-2">Mulai Sesi Belajar</h4>
                    <p class="text-gray-600 mb-4">Scan QR code siswa atau klik tombol di bawah untuk check-in</p>
                    
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="checkin">
                        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-medium">
                            <i class="fas fa-sign-in-alt mr-2"></i>Check In
                        </button>
                    </form>
                </div>
                
            <?php elseif ($current_session['status'] === 'in_progress'): ?>
                <!-- Check-out Form with Evaluation -->
                <div>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-600 rounded-full animate-pulse mr-3"></div>
                            <div>
                                <p class="font-medium text-blue-800">Sesi Sedang Berlangsung</p>
                                <p class="text-sm text-blue-600">Check-in: <?php echo date('H:i', strtotime($current_session['checkin_time'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="checkout">
                        
                        <h4 class="text-lg font-semibold text-gray-800">Evaluasi Sesi</h4>
                        
                        <!-- Rating Scores -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Teknik Vokal (1-10)</label>
                                <select name="nilai_teknik" class="w-full border border-gray-300 rounded-md p-2">
                                    <option value="">Pilih Nilai</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pitch Control (1-10)</label>
                                <select name="nilai_pitch" class="w-full border border-gray-300 rounded-md p-2">
                                    <option value="">Pilih Nilai</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rhythm (1-10)</label>
                                <select name="nilai_rhythm" class="w-full border border-gray-300 rounded-md p-2">
                                    <option value="">Pilih Nilai</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Expression (1-10)</label>
                                <select name="nilai_expression" class="w-full border border-gray-300 rounded-md p-2">
                                    <option value="">Pilih Nilai</option>
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Comments -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan & Catatan</label>
                            <textarea name="keterangan" rows="4" 
                                      class="w-full border border-gray-300 rounded-md p-3 focus:ring-indigo-500 focus:border-indigo-500"
                                      placeholder="Tulis catatan tentang progress siswa, area yang perlu diperbaiki, atau pencapaian hari ini..."></textarea>
                        </div>
                        
                        <div class="flex justify-center">
                            <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 font-medium">
                                <i class="fas fa-sign-out-alt mr-2"></i>Selesaikan Sesi
                            </button>
                        </div>
                    </form>
                </div>
                
            <?php else: ?>
                <!-- Session Completed -->
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-gray-600 text-3xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800 mb-2">Sesi Telah Selesai</h4>
                    <p class="text-gray-600 mb-4">
                        Check-in: <?php echo date('H:i', strtotime($current_session['checkin_time'])); ?> | 
                        Check-out: <?php echo date('H:i', strtotime($current_session['checkout_time'])); ?>
                    </p>
                    <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                        Kembali ke Dashboard
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="dashboard.php" class="text-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-home text-gray-600 text-2xl mb-2 block"></i>
                    <span class="text-sm text-gray-700">Dashboard</span>
                </a>
                <a href="jadwal_calendar.php" class="text-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-calendar text-gray-600 text-2xl mb-2 block"></i>
                    <span class="text-sm text-gray-700">Jadwal</span>
                </a>
            </div>
        </div>
    </div>
</main>

<?php include 'partials/footer.php'; ?>
