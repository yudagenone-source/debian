php
<?php
// This would be a separate CMS dashboard
// For simplicity, we'll just create a placeholder
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php"); // Redirect to main admin login
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS - Pengaturan Website</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="p-10 bg-white rounded-lg shadow-xl text-center">
            <h1 class="text-3xl font-bold text-gray-800">CMS Website Utama</h1>
            <p class="text-gray-600 mt-2">Area ini untuk mengelola konten website utama.</p>
            <div class="mt-6 space-y-3">
                <a href="#" class="block bg-blue-500 text-white py-2 px-4 rounded">Atur Jadwal Tampil</a>
                <a href="#" class="block bg-green-500 text-white py-2 px-4 rounded">Atur Price List</a>
                <a href="#" class="block bg-purple-500 text-white py-2 px-4 rounded">Atur Galeri</a>
                <a href="#" class="block bg-yellow-500 text-white py-2 px-4 rounded">Atur Berita</a>
            </div>
            <a href="../admin/dashboard.php" class="mt-8 inline-block text-indigo-600 hover:underline">Kembali ke Admin Panel</a>
        </div>
    </div>
</body>
</html>
