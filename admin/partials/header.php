<?php
ob_start();
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/database.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Flash message logic
$flash_message = '';
if (isset($_SESSION['flash_message'])) {
    $flash_message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Dashboard'; ?> </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar { transition: width 0.3s ease-in-out; }
        .sidebar .nav-text { transition: opacity 0.2s ease-in-out, transform 0.3s ease-in-out; }
        .sidebar.collapsed { width: 5rem; }
        .sidebar.collapsed .nav-text { opacity: 0; transform: translateX(-10px); pointer-events: none; }
        .sidebar:not(.collapsed) { width: 16rem; }
        .main-content { transition: margin-left 0.3s ease-in-out; }
        .sidebar.collapsed ~ .main-content { margin-left: 5rem; }
        .sidebar:not(.collapsed) ~ .main-content { margin-left: 16rem; }
        .active-link { background-color: #1D4ED8; color: white; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <?php include 'sidebar.php'; ?>
        <div class="flex-1 flex flex-col main-content">
            <?php if ($flash_message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 m-4" role="alert">
                <p><?php echo $flash_message; ?></p>
            </div>
            <?php endif; ?>
