<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Luxury Cinematic Event Management</title>
    <meta name="description" content="PHILIA EVENTS is a luxury cinematic event management agency.">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (Using CDN for this setup since no build step configured for runtime) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        philia: {
                            gold: '#D4AF37',
                            black: '#0C0C0C',
                            silver: '#C0C0C0',
                            light: '#F5F5F5',
                            burgundy: '#7A1F33',
                            cream: '#F2E2C4'
                        }
                    },
                    fontFamily: {
                        sans: ['"Cinzel"', 'sans-serif'],
                        body: ['"Lato"', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= url('assets/css/input.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/custom.css') ?>">
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body class="bg-philia-black text-philia-light font-body antialiased">
    <?php include __DIR__ . '/navbar.php'; ?>
