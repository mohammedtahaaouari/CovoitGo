<?php
require_once '../config/db.php';
require_once 'header.php';

$sql = "SELECT trips.*, users.name AS driver_name
        FROM trips
        INNER JOIN users ON trips.driver_id = users.id
        ORDER BY trips.trip_date ASC, trips.trip_time ASC";
$result = $conn->query($sql);
$totalTrips = $result ? $result->num_rows : 0;
?>

<main class="flex-grow">

    <section id="accueil" class="bg-gradient-to-br from-blue-600 to-blue-800 text-white py-14 sm:py-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight mb-4">
                Voyagez ensemble, payez moins cher.
            </h1>
            <p class="text-blue-100 text-base sm:text-lg mb-8 max-w-2xl mx-auto">
                Trouvez un trajet de covoiturage fiable entre les villes du Maroc en quelques clics.
            </p>

            <form action="#trajets" method="GET" class="bg-white p-3 sm:p-4 rounded-2xl shadow-lg grid grid-cols-1 md:grid-cols-3 gap-3 text-slate-800">
                <div>
                    <label for="depart" class="sr-only">Ville de départ</label>
                    <input
                        type="text"
                        id="depart"
                        name="depart"
                        placeholder="Ville de départ (ex: Marrakech)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    >
                </div>
                <div>
                    <label for="arrivee" class="sr-only">Ville d'arrivée</label>
                    <input
                        type="text"
                        id="arrivee"
                        name="arrivee"
                        placeholder="Ville d'arrivée (ex: Casablanca)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    >
                </div>
                <button
                    type="submit"
                    class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 px-6 rounded-xl shadow-sm transition cursor-pointer"
                >
                    Rechercher
                </button>
            </form>
        </div>
    </section>

    <section id="trajets" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-2">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Trajets disponibles</h2>
                <p class="text-slate-500 text-sm mt-1">Choisissez un trajet et réservez votre place facilement.</p>
            </div>
            <span class="text-sm font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                <?= $totalTrips ?> trajet<?= $totalTrips > 1 ? 's' : '' ?> trouvé<?= $totalTrips > 1 ? 's' : '' ?>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($trip = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-4">
                                <h3 class="text-lg font-bold text-slate-900">
                                    <?= htmlspecialchars($trip['departure_city']) ?> &rarr; <?= htmlspecialchars($trip['arrival_city']) ?>
                                </h3>
                                <span class="text-lg font-bold text-emerald-600 whitespace-nowrap">
                                    <?= number_format($trip['price'], 0) ?> DH
                                </span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-600 mb-5">
                                <p><span class="font-medium text-slate-800">Date :</span> <?= date('d/m/Y', strtotime($trip['trip_date'])) ?></p>
                                <p><span class="font-medium text-slate-800">Heure :</span> <?= substr($trip['trip_time'], 0, 5) ?></p>
                                <p><span class="font-medium text-slate-800">Conducteur :</span> <?= htmlspecialchars($trip['driver_name']) ?></p>
                                <p><span class="font-medium text-slate-800">Places restantes :</span> <span class="text-blue-600 font-semibold"><?= (int)$trip['seats'] ?> place<?= (int)$trip['seats'] > 1 ? 's' : '' ?></span></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            onclick="showToast('Réservation demandée pour <?= htmlspecialchars($trip['departure_city'], ENT_QUOTES) ?> → <?= htmlspecialchars($trip['arrival_city'], ENT_QUOTES) ?>.')"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl transition cursor-pointer"
                        >
                            Réserver
                        </button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-slate-500 col-span-full text-center">Aucun trajet disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </section>

    <section id="reservations" class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Mes réservations / Réservations reçues</h2>
                <p class="text-slate-500 text-sm mt-1">Suivez l'état de vos réservations (en attente, confirmée, annulée).</p>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-sm">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3.5">Trajet</th>
                            <th class="px-5 py-3.5">Passager / Conducteur</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Places</th>
                            <th class="px-5 py-3.5">Statut</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-medium text-slate-900">Marrakech &rarr; Casablanca</td>
                            <td class="px-5 py-4 text-slate-600">Youssef Benali</td>
                            <td class="px-5 py-4 text-slate-600">24/12/2026</td>
                            <td class="px-5 py-4 text-slate-600">1</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                    Confirmée
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                <button onclick="showToast('Ouverture du formulaire d\'avis...')" class="text-blue-600 hover:underline font-medium cursor-pointer">Laisser un avis</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div id="publier" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900 mb-1">Publier un trajet</h2>
                <p class="text-sm text-slate-500 mb-6">Proposez un nouveau covoiturage aux autres membres.</p>

                <form action="#" method="POST" onsubmit="event.preventDefault(); showToast('Trajet publié (exemple statique).');" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Ville de départ</label>
                            <input type="text" name="departure_city" required placeholder="Ex: Marrakech" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Ville d'arrivée</label>
                            <input type="text" name="arrival_city" required placeholder="Ex: Agadir" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Date</label>
                            <input type="date" name="trip_date" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Heure</label>
                            <input type="time" name="trip_time" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Prix (DH)</label>
                            <input type="number" name="price" min="1" required placeholder="Ex: 70" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nombre de places</label>
                            <input type="number" name="seats" min="1" max="8" required placeholder="Ex: 3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2.5 px-4 rounded-xl transition cursor-pointer mt-2">
                        Publier le trajet
                    </button>
                </form>
            </div>

            <div id="inscription" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <h2 id="connexion" class="text-xl font-bold text-slate-900 mb-1">Créer un compte (Inscription)</h2>
                <p class="text-sm text-slate-500 mb-6">Rejoignez CovoitGo en tant que conducteur ou passager.</p>

                <form action="#" method="POST" onsubmit="event.preventDefault(); showToast('Compte créé (exemple statique).');" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nom complet</label>
                        <input type="text" name="name" required placeholder="Ex: Sara Amrani" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" required placeholder="exemple@mail.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
                            <input type="tel" name="phone" required placeholder="06 00 00 00 00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl transition cursor-pointer mt-2">
                        S'inscrire
                    </button>
                </form>
            </div>

        </div>
    </section>

</main>

<?php require_once 'footer.php'; ?>