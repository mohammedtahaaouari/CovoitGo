<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo - Covoiturage simple et rapide</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="flex items-center gap-2 text-2xl font-bold text-blue-600">
                    <span class="bg-blue-600 text-white p-1.5 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </span>
                    Covoit<span class="text-emerald-500">Go</span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="index.php" class="hover:text-blue-600 transition">Accueil (Trajets)</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="my_trips.php" class="hover:text-blue-600 transition">Mes trajets</a>
                        <a href="reservations.php" class="hover:text-blue-600 transition">Réservations</a>
                    <?php endif; ?>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-sm text-slate-600">Bonjour, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                        <a href="../traitements/logout.php" class="text-sm font-medium text-red-600 hover:bg-red-50 px-3 py-2 rounded-lg transition">Déconnexion</a>
                    <?php else: ?>
                        <a href="login.php" class="text-sm font-medium text-slate-700 hover:text-blue-600 px-3 py-2 rounded-lg transition">Connexion</a>
                        <a href="register.php" class="text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition">Inscription</a>
                    <?php endif; ?>
                </div>

                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Ouvrir le menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-2 text-sm font-medium">
            <a href="index.php" class="block py-2 text-slate-700 hover:text-blue-600">Accueil (Trajets)</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="my_trips.php" class="block py-2 text-slate-700 hover:text-blue-600">Mes trajets</a>
                <a href="reservations.php" class="block py-2 text-slate-700 hover:text-blue-600">Réservations</a>
                <a href="../traitements/logout.php" class="block py-2 text-red-600">Déconnexion</a>
            <?php else: ?>
                <hr class="border-slate-200 my-2">
                <a href="login.php" class="block py-2 text-slate-700 hover:text-blue-600">Connexion</a>
                <a href="register.php" class="block py-2 text-center bg-blue-600 text-white rounded-lg">Inscription</a>
            <?php endif; ?>
        </div>
    </header>