<?php
session_start();
if (!isset($_SESSION['guru_id'])) {
    header('Location: index.php');
    exit();
}
require '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Anastasya Vocal Arts</title>

    <!-- PWA Configuration -->
    <link rel="manifest" href="/guru/manifest.json">
    <meta name="theme-color" content="#EE3A6A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="AVA Guru">
    <link rel="apple-touch-icon" href="/user/assets/images/icon-192x192.png">

    <!-- CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cream': '#FFFEE0',
                        'pink-light': '#F5A6BB',
                        'pink-dark': '#9E0232',
                        'pink-accent': '#EE3A6A',
                        'yellow-bright': '#FFE66D',
                        'blue-soft': '#78B2FB'
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .animate-slide-in {
            animation: slideInFromLeft 0.5s ease-out forwards;
        }
        @keyframes slideInFromLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>

    <!-- PWA Scripts -->
    <script src="/guru/main.js" defer></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Install PWA Prompt -->
    <div id="install-container" class="fixed top-4 left-4 right-4 z-50 p-4 bg-white/95 rounded-2xl shadow-lg border border-pink-light/30 animate-slide-in" style="display: none;">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-pink-accent to-pink-dark rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-cream" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 011 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-pink-dark">Install Guru App</h4>
                    <p class="text-sm text-pink-dark/70">Akses mudah di HP Anda</p>
                </div>
            </div>
            <button id="install-button" class="px-4 py-2 bg-gradient-to-r from-pink-accent to-pink-dark text-cream rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                Install
            </button>
        </div>
    </div>

    <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-2">
                        <i data-lucide="user-circle-2" class="text-indigo-600"></i>
                        <h1 class="text-xl font-bold text-gray-900">AVA Teacher</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="logout.php" class="flex items-center space-x-1 text-sm text-red-500 hover:text-red-700">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <main class="flex-grow">
            <div class="flex flex-col md:flex-row md:h-[calc(100vh-80px)]">
                <aside class="bg-indigo-700 text-white w-64 space-y-6 py-7 px-2">
                    <nav class="flex flex-col space-y-2">
                        <ul>
                            <li>
                                <a href="dashboard.php" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-indigo-700">
                                    <i class="fas fa-home w-5 h-5"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="jadwal_calendar.php" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-indigo-700">
                                    <i class="fas fa-calendar w-5 h-5"></i>
                                    <span>Kalender Jadwal</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </aside>
                <div class="flex-1 p-8 overflow-y-auto">


                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-blue-100 text-blue-700 rounded-full p-3">
                                        <i data-lucide="users" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Siswa Aktif</p>
                                        <p class="text-2xl font-semibold text-gray-900">150</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-green-100 text-green-700 rounded-full p-3">
                                        <i data-lucide="book-open" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Materi Tersedia</p>
                                        <p class="text-2xl font-semibold text-gray-900">25</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-purple-100 text-purple-700 rounded-full p-3">
                                        <i data-lucide="calendar-check-2" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Jadwal Hari Ini</p>
                                        <p class="text-2xl font-semibold text-gray-900">5</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">

                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-semibold text-gray-900">Jadwal Mengajar Hari Ini</h2>
                                <a href="jadwal_detail.php" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
                            </div>
                            <div class="space-y-4">

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-indigo-100 text-indigo-700 rounded-full p-2">
                                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Matematika Dasar</p>
                                            <p class="text-sm text-gray-500">08:00 - 09:30</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-green-600 bg-green-200">
                                        Selesai
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-blue-100 text-blue-700 rounded-full p-2">
                                            <i data-lucide="book-open" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Fisika Kuantum</p>
                                            <p class="text-sm text-gray-500">10:00 - 11:30</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-yellow-600 bg-yellow-200">
                                        Belum Mulai
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-purple-100 text-purple-700 rounded-full p-2">
                                            <i data-lucide="speech" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Bahasa Inggris</p>
                                            <p class="text-sm text-gray-500">13:00 - 14:30</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-orange-600 bg-orange-200">
                                        Sedang Berlangsung
                                    </span>
                                </div>
                            </div>
                        </div>


                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-semibold text-gray-900">Pengumuman Terbaru</h2>
                                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="bg-red-100 text-red-700 rounded-full p-2">
                                        <i data-lucide="bullhorn" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">Pemberitahuan Ujian Susulan</p>
                                        <p class="text-sm text-gray-500">Akan diadakan pada tanggal 25 Desember 2023 untuk mata pelajaran Fisika.</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div class="bg-yellow-100 text-yellow-700 rounded-full p-2">
                                        <i data-lucide="calendar-plus-2" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">Jadwal Libur Semester</p>
                                        <p class="text-sm text-gray-500">Libur semester akan dimulai pada 20 Desember 2023 hingga 10 Januari 2024.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.create();
    </script>
</body>
</html>