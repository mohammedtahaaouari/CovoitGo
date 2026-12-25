<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=Connectez-vous+pour+accéder+à+cette+page.');
    exit;
}
require_once '../config/db.php';
require_once 'header.php';

$driverId = $_SESSION['user_id'];

$editTrip = null;
if (!empty($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmtEdit = $conn->prepare('SELECT * FROM trips WHERE id = ? AND driver_id = ?');
    $stmtEdit->bind_param('ii', $editId, $driverId);
    $stmtEdit->execute();
    $editTrip = $stmtEdit->get_result()->fetch_assoc();
}

$stmt = $conn->prepare('SELECT * FROM trips WHERE driver_id = ? ORDER BY trip_date ASC, trip_time ASC');
$stmt->bind_param('i', $driverId);
$stmt->execute();
$myTrips = $stmt->get_result();
?>

<main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">
            <?= $editTrip ? 'Modifier le trajet' : 'Publier un trajet' ?>
        </h1>
        <p class="text-sm text-slate-500 mb-6">Remplissez les informations de votre trajet.</p>

        <?php if (!empty($_GET['success'])): ?>
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <form action="../traitements/<?= $editTrip ? 'update_trip.php' : 'add_trip.php' ?>" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if ($editTrip): ?>
                <input type="hidden" name="id" value="<?= (int)$editTrip['id'] ?>">
            <?php endif; ?>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Départ</label>
                <input type="text" name="departure_city" required value="<?= htmlspecialchars($editTrip['departure_city'] ?? '') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Arrivée</label>
                <input type="text" name="arrival_city" required value="<?= htmlspecialchars($editTrip['arrival_city'] ?? '') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Date</label>
                <input type="date" name="trip_date" required value="<?= htmlspecialchars($editTrip['trip_date'] ?? '') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Heure</label>
                <input type="time" name="trip_time" required value="<?= htmlspecialchars(substr($editTrip['trip_time'] ?? '', 0, 5)) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Prix (DH)</label>
                <input type="number" step="0.01" min="1" name="price" required value="<?= htmlspecialchars($editTrip['price'] ?? '') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Places</label>
                <input type="number" min="1" max="8" name="seats" required value="<?= htmlspecialchars($editTrip['seats'] ?? '') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-2 lg:col-span-3 flex gap-3">
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-6 py-2.5 rounded-xl transition cursor-pointer">
                    <?= $editTrip ? 'Enregistrer les modifications' : 'Publier le trajet' ?>
                </button>
                <?php if ($editTrip): ?>
                    <a href="my_trips.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-5 py-2.5 rounded-xl transition">Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section>
        <h2 class="text-xl font-bold text-slate-900 mb-4">Mes trajets</h2>
        <?php if ($myTrips->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($trip = $myTrips->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="font-bold text-slate-900">
                                    <?= htmlspecialchars($trip['departure_city']) ?> &rarr; <?= htmlspecialchars($trip['arrival_city']) ?>
                                </h3>
                                <span class="font-bold text-emerald-600"><?= number_format($trip['price'], 0) ?> DH</span>
                            </div>
                            <p class="text-sm text-slate-600">Date : <?= date('d/m/Y', strtotime($trip['trip_date'])) ?> à <?= substr($trip['trip_time'], 0, 5) ?></p>
                            <p class="text-sm text-slate-600 mb-4">Places : <?= (int)$trip['seats'] ?></p>
                        </div>
                        <div class="flex gap-2">
                            <a href="my_trips.php?edit=<?= (int)$trip['id'] ?>" class="flex-1 text-center bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium py-2 rounded-xl text-sm transition">Modifier</a>
                            <form action="../traitements/delete_trip.php" method="POST" onsubmit="return confirm('Supprimer ce trajet ?');" class="flex-1">
                                <input type="hidden" name="id" value="<?= (int)$trip['id'] ?>">
                                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-medium py-2 rounded-xl text-sm transition cursor-pointer">Supprimer</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-slate-500 bg-white border border-slate-200 rounded-2xl p-6 text-center">Vous n'avez encore publié aucun trajet.</p>
        <?php endif; ?>
    </section>

</main>

<?php require_once 'footer.php'; ?>