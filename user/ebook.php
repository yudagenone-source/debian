<?php 
include 'partials/header.php'; 

$ebooks = $pdo->query("SELECT * FROM ebooks ORDER BY tanggal_upload DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<title>E-Book</title>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pb-24">
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">E-Books</h1>
            <p class="text-gray-500">Learning materials available for you.</p>
        </header>

        <?php if (empty($ebooks)): ?>
            <div class="text-center text-gray-500 py-16">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-x mx-auto h-12 w-12 text-gray-400 mb-4"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><path d="m14.5 10.5-5 5"/><path d="m9.5 10.5 5 5"/></svg>
                <p>No e-books are available at the moment.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <?php foreach ($ebooks as $ebook): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex">
                    <img src="<?php echo htmlspecialchars('../' . $ebook['gambar_cover'] ?? 'assets/images/mask_group_2.svg'); ?>" alt="Cover" class="w-1/3 h-auto object-cover">
                    <div class="p-4 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($ebook['judul']); ?></h3>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2"><?php echo htmlspecialchars($ebook['deskripsi']); ?></p>
                        </div>
                        <a href="<?php echo htmlspecialchars('../' . $ebook['file_path']); ?>" download class="mt-4 inline-block bg-cyan-500 text-white text-center text-sm font-semibold py-2 px-4 rounded-lg hover:bg-cyan-600 transition">
                            Download
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
</html>
