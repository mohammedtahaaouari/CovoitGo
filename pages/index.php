<?php
require_once '../config/db.php';
require_once 'header.php';

$depart  = trim($_GET['depart'] ?? '');
$arrivee = trim($_GET['arrivee'] ?? '');

$sql = "SELECT trips.*, users.name AS driver_name,
               trips.seats - COALESCE((
                   SELECT SUM(r.seats_booked)
                   FROM reservations r
                   WHERE r.trip_id = trips.id AND r.status != 'annule'
               ), 0) AS remaining_seats
        FROM trips
        INNER JOIN users ON trips.driver_id = users.id
        WHERE trips.departure_city LIKE ? AND trips.arrival_city LIKE ?
        ORDER BY trips.trip_date ASC, trips.trip_time ASC";

$stmt = $conn->prepare($sql);
$likeDepart  = '%' . $depart . '%';
$likeArrivee = '%' . $arrivee . '%';
$stmt->bind_param('ss', $likeDepart, $likeArrivee);
$stmt->execute();
$result = $stmt->get_result();
$totalTrips = $result ? $result->num_rows : 0;
?>

<main class="flex-grow">

    <section id="accueil" class="bg-blue-700 text-white py-14 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl sm:text-4xl font-bold mb-3">
                Voyagez ensemble, payez moins cher.
            </h1>
            <p class="text-blue-100 mb-8">
                Trouvez un trajet de covoiturage entre les villes du Maroc.
            </p>

            <form action="#trajets" method="GET" class="bg-white p-3 rounded-2xl shadow-lg grid grid-cols-1 md:grid-cols-3 gap-3 text-slate-800">
                <input
                    type="text"
                    name="depart"
                    value="<?= htmlspecialchars($depart) ?>"
                    placeholder="Ville de départ"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm"
                >
                <input
                    type="text"
                    name="arrivee"
                    value="<?= htmlspecialchars($arrivee) ?>"
                    placeholder="Ville d'arrivée"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm"
                >
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 rounded-xl cursor-pointer">
                    Rechercher
                </button>
            </form>
        </div>
    </section>

    <section id="trajets" class="max-w-6xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Trajets disponibles</h2>
            <span class="text-sm font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                <?= $totalTrips ?> trajet<?= $totalTrips > 1 ? 's' : '' ?>
            </span>
        </div>

        <?php if (!empty($_GET['error'])): ?>
            <div class="mb-6 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_GET['success'])): ?>
            <div class="mb-6 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($trip = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <h3 class="text-lg font-bold text-slate-900">
                                    <?= htmlspecialchars($trip['departure_city']) ?> &rarr; <?= htmlspecialchars($trip['arrival_city']) ?>
                                </h3>
                                <span class="text-lg font-bold text-emerald-600">
                                    <?= number_format($trip['price'], 0) ?> DH
                                </span>
                            </div>
                            <div class="space-y-1 text-sm text-slate-600 mb-5">
                                <p><strong>Date :</strong> <?= date('d/m/Y', strtotime($trip['trip_date'])) ?> à <?= substr($trip['trip_time'], 0, 5) ?></p>
                                <p><strong>Conducteur :</strong> <?= htmlspecialchars($trip['driver_name']) ?></p>
                                <p><strong>Places restantes :</strong> <span class="text-blue-600 font-semibold"><?= (int)$trip['remaining_seats'] ?></span></p>
                            </div>
                        </div>

                        <?php if ((int)$trip['remaining_seats'] > 0): ?>
                            <form action="../traitements/book_trip.php" method="POST" class="flex gap-2">
                                <input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>">
                                <input
                                    type="number"
                                    name="seats_booked"
                                    min="1"
                                    max="<?= (int)$trip['remaining_seats'] ?>"
                                    value="1"
                                    required
                                    class="w-16 px-2 py-2 rounded-xl border border-slate-300 text-sm text-center"
                                >
                                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-xl cursor-pointer">
                                    Réserver
                                </button>
                            </form>
                        <?php else: ?>
                            <p class="text-center bg-slate-100 text-slate-500 font-medium py-2 rounded-xl text-sm">
                                Complet
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-slate-500 col-span-full text-center">Aucun trajet disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php require_once 'footer.php'; ?>