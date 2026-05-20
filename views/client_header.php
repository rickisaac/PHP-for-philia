<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth_functions.php';

// Ensure user is logged in
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal - PHILIA EVENTS</title>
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
<body class="bg-[#0a0a0a] text-white font-body antialiased flex flex-col min-h-screen">
    <!-- Top Navbar -->
    <nav class="bg-black border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= url('/') ?>" class="text-xl font-sans font-bold text-philia-gold tracking-widest">
                        PHILIA PORTAL
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-400">Hello, <?= htmlspecialchars($_SESSION['first_name'] ?? 'Client') ?></span>
                    <a href="<?= url('/actions/process_login.php?action=logout') ?>" class="text-sm text-white hover:text-philia-gold transition border border-white/20 px-3 py-1 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex flex-1 max-w-7xl mx-auto w-full">
        <!-- Sidebar -->
        <?php include __DIR__ . '/client_sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8">
