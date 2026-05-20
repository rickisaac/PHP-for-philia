<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth_functions.php';

// Ensure user is admin
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PHILIA EVENTS</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        philia: { gold: '#D4AF37', black: '#0C0C0C', silver: '#C0C0C0', light: '#F5F5F5' }
                    },
                    fontFamily: { sans: ['"Cinzel"', 'sans-serif'], body: ['"Lato"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-philia-black text-white font-body antialiased flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <?php include __DIR__ . '/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        <header class="bg-black border-b border-white/10 h-16 flex items-center justify-between px-6">
            <h2 class="text-xl font-sans font-bold text-philia-gold">Dashboard</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400">Welcome, Admin</span>
                <a href="<?= url('/actions/process_login.php?action=logout') ?>" class="text-sm text-white hover:text-philia-gold transition border border-white/20 px-3 py-1 rounded">Logout</a>
            </div>
        </header>

        <!-- Main Scrollable Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#0a0a0a] p-6">
