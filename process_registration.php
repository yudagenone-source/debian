<?php
require_once 'config/database.php';
require_once 'midtrans_helper.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$upload_dir = 'uploads/profil/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$error = '';
$success = '';

try {
    // Get form data
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $nama_panggilan = $_POST['nama_panggilan'] ?? '';
    $tempat_lahir = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat_lengkap = $_POST['alamat_lengkap'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $nama_orang_tua = $_POST['nama_orang_tua'] ?? '';
    $pekerjaan_orang_tua = $_POST['pekerjaan_orang_tua'] ?? '';
    $telepon_orang_tua = $_POST['telepon_orang_tua'] ?? '';
    $email_orang_tua = $_POST['email_orang_tua'] ?? '';
    $pendidikan_terakhir = $_POST['pendidikan_terakhir'] ?? '';
    $kelas_semester = $_POST['kelas_semester'] ?? '';
    $hobi_minat = $_POST['hobi_minat'] ?? '';
    $pengalaman_musik = $_POST['pengalaman_musik'] ?? '';
    $genre_favorit = $_POST['genre_favorit'] ?? '';
    $pernah_lomba = $_POST['pernah_lomba'] ?? '';
    $detail_lomba = $_POST['detail_lomba'] ?? '';
    $motivasi_harapan = $_POST['motivasi_harapan'] ?? '';
    $referensi_lagu = $_POST['referensi_lagu'] ?? '';
    $riwayat_kesehatan = $_POST['riwayat_kesehatan'] ?? '';
    $kode_promo = $_POST['kode_promo'] ?? '';

    // Validation
    if (empty($nama_lengkap) || empty($telepon) || empty($email) || empty($password)) {
        throw new Exception('Silahkan lengkapi semua field yang wajib');
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM siswa WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        throw new Exception('Email sudah terdaftar');
    }

    $promo_data = null;
    $harga_kursus = get_setting($pdo, 'harga_kursus_standar'); // Get default course price
    $biaya_pendaftaran = get_setting($pdo, 'biaya_pendaftaran_standar'); // Get default registration fee

    // Validate promo code if provided
    if (!empty($kode_promo)) {
        $promo_data = get_promo_details($pdo, $kode_promo);
        if (!$promo_data) {
            throw new Exception('Kode promo tidak valid');
        }
        $harga_kursus = $promo_data['harga_kursus'];
        $biaya_pendaftaran = $promo_data['biaya_pendaftaran'];
    }

    // Handle file upload
    $foto_path = null;
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['foto_profil']['type'], $allowed_types)) {
            $file_name = uniqid() . '-' . basename($_FILES['foto_profil']['name']);
            $foto_path = $upload_dir . $file_name;
            if (!move_uploaded_file($_FILES['foto_profil']['tmp_name'], $foto_path)) {
                $foto_path = null; // Reset if upload fails
            }
        }
    }

    $pdo->beginTransaction();

    // Insert student data
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $qr_code_identifier = 'AVA-' . uniqid();

    $stmt = $pdo->prepare("
        INSERT INTO siswa (
            nama_lengkap, nama_panggilan, tempat_lahir, tanggal_lahir, jenis_kelamin,
            alamat_lengkap, telepon, email, password, nama_orang_tua, pekerjaan_orang_tua,
            telepon_orang_tua, email_orang_tua, pendidikan_terakhir, kelas_semester,
            hobi_minat, pengalaman_musik, genre_favorit, pernah_lomba, detail_lomba,
            motivasi_harapan, referensi_lagu, riwayat_kesehatan, foto_profil, kode_promo,
            biaya_per_bulan, durasi_bulan, status_pembayaran, qr_code_identifier, tanggal_pendaftaran
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 'pending', ?, NOW()
        )
    ");

    $stmt->execute([
        $nama_lengkap, $nama_panggilan, $tempat_lahir, $tanggal_lahir, $jenis_kelamin,
        $alamat_lengkap, $telepon, $email, $hashed_password, $nama_orang_tua, $pekerjaan_orang_tua,
        $telepon_orang_tua, $email_orang_tua, $pendidikan_terakhir, $kelas_semester,
        $hobi_minat, $pengalaman_musik, $genre_favorit, $pernah_lomba, $detail_lomba,
        $motivasi_harapan, $referensi_lagu, $riwayat_kesehatan, $foto_path, $kode_promo,
        $harga_kursus, $qr_code_identifier
    ]);

    $student_id = $pdo->lastInsertId();

    // Create payment record
    $order_id = 'REG-' . $student_id . '-' . time();
    $gross_amount = $harga_kursus + $biaya_pendaftaran;

    $stmt = $pdo->prepare("
        INSERT INTO payments (
            student_id, order_id, gross_amount, harga_kursus, biaya_pendaftaran,
            kode_promo, transaction_status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");

    $stmt->execute([
        $student_id, $order_id, $gross_amount, $harga_kursus,
        $biaya_pendaftaran, $kode_promo
    ]);

    // Generate Midtrans payment using cURL
    $midtrans_server_key = get_setting($pdo, 'midtrans_server_key');
    if ($midtrans_server_key) {
        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int)$gross_amount,
            ],
            'customer_details' => [
                'first_name' => $nama_lengkap,
                'email' => $email,
                'phone' => $telepon,
            ],
            'item_details' => [
                [
                    'id' => 'kursus',
                    'price' => (int)$harga_kursus,
                    'quantity' => 1,
                    'name' => !empty($promo_data) ? 'Biaya Kursus - ' . $promo_data['nama_promo'] : 'Biaya Kursus'
                ],
                [
                    'id' => 'registrasi',
                    'price' => (int)$biaya_pendaftaran,
                    'quantity' => 1,
                    'name' => 'Biaya Pendaftaran'
                ]
            ]
        ];

        try {
            // Create snap token using midtrans helper
            $snapToken = createSnapToken($params, $midtrans_server_key);

            // Update payment with snap token
            $stmt = $pdo->prepare("UPDATE payments SET snap_token = ? WHERE order_id = ?");
            $stmt->execute([$snapToken, $order_id]);

        } catch (Exception $e) {
            // Log error but don't stop the process
            error_log('Midtrans error: ' . $e->getMessage());
            $snapToken = null;
        }
    }

    $pdo->commit();

    // Send invoice email
    require_once 'email_helper.php';
    sendInvoiceEmail($pdo, $student_id, $order_id);

    // Store registration data in session for payment page
    $_SESSION['registration_success'] = true;
    $_SESSION['student_id'] = $student_id;
    $_SESSION['order_id'] = $order_id;
    $_SESSION['student_name'] = $nama_lengkap;
    $_SESSION['gross_amount'] = $gross_amount;
    $_SESSION['promo_name'] = $promo_data ? $promo_data['nama_promo'] : null;

    header('Location: payment_page.php');
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log the error for debugging
    error_log("Registration Error: " . $e->getMessage());
    error_log("File: " . $e->getFile() . " Line: " . $e->getLine());

    $error = $e->getMessage();
    $_SESSION['registration_error'] = $error;
    // Redirect back to register.php, passing the error message
    header('Location: register.php?error=' . urlencode($error));
    exit;
}
?>