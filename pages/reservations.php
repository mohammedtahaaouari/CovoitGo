<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=Connectez-vous+pour+accéder+à+vos+réservations.');
    exit;
}
require_once '../config/db.php';
require_once 'header.php';

$userId = $_SESSION['user_id'];

$sqlSent = "SELECT reservations.*, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, users.name AS driver_name
            FROM reservations
            INNER JOIN trips ON reservations.trip_id = trips.id
            INNER JOIN users ON trips.driver_id = users.id
            WHERE reservations.passenger_id = ?
            ORDER BY trips.trip_date DESC";
$stmtSent = $conn->prepare($sqlSent);
$stmtSent->bind_param('i', $userId);
$stmtSent->execute();
$myReservations = $stmtSent->get_result();

$sqlReceived = "SELECT reservations.*, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, users.name AS passenger_name
                FROM reservations
                INNER JOIN trips ON reservations.trip_id = trips.id
                INNER JOIN users ON reservations.passenger_id = users.id
                WHERE trips.driver_id = ?
                ORDER BY trips.trip_date DESC";
$stmtReceived = $conn->prepare($sqlReceived);
$stmtReceived->bind_param('i', $userId);
$stmtReceived->execute();
$receivedReservations = $stmtReceived->get_result();
?>

<main class="flex-grow max-w-6xl w-full mx-auto px-4 py-10 space-y-10">

    <?php if (!empty($_GET['error'])): ?>
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['success'])): ?>
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>

    <section>
        <h1 class="text-2xl font-bold text-slate-900 mb-4">Mes réservations (Passager)</h1>
        <div class="overflow-x-auto bg-white rounded-2xl border border-slate-200 shadow-sm">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold">
                    <tr>
                        <th class="px-5 py-3">Trajet</th>
                        <th class="px-5 py-3">Conducteur</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Places</th>
                        <th class="px-5 py-3">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if ($myReservations->num_rows > 0): ?>
                        <?php while ($row = $myReservations->fetch_assoc()): ?>
                            <tr>
                                <td class="px-5 py-3 font-medium"><?= htmlspecialchars($row['departure_city']) ?> &rarr; <?= htmlspecialchars($row['arrival_city']) ?></td>
                                <td class="px-5 py-3"><?= htmlspecialchars($row['driver_name']) ?></td>
                                <td class="px-5 py-3"><?= date('d/m/Y', strtotime($row['trip_date'])) ?> à <?= substr($row['trip_time'], 0, 5) ?></td>
                                <td class="px-5 py-3"><?= (int)$row['seats_booked'] ?></td>
                                <td class="px-5 py-3 font-medium"><?= htmlspecialchars($row['status']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-slate-500">Aucune réservation effectuée.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Réservations reçues (Conducteur)</h2>
        <div class="overflow-x-auto bg-white rounded-2xl border border-slate-200 shadow-sm">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-semibold">
                    <tr>
                        <th class="px-5 py-3">Trajet</th>
                        <th class="px-5 py-3">Passager</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Places</th>
                        <th class="px-5 py-3">Statut</th>
                        <th class="px-5 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if ($receivedReservations->num_rows > 0): ?>
                        <?php while ($row = $receivedReservations->fetch_assoc()): ?>
                            <tr>
                                <td class="px-5 py-3 font-medium"><?= htmlspecialchars($row['departure_city']) ?> &rarr; <?= htmlspecialchars($row['arrival_city']) ?></td>
                                <td class="px-5 py-3"><?= htmlspecialchars($row['passenger_name']) ?></td>
                                <td class="px-5 py-3"><?= date('d/m/Y', strtotime($row['trip_date'])) ?> à <?= substr($row['trip_time'], 0, 5) ?></td>
                                <td class="px-5 py-3"><?= (int)$row['seats_booked'] ?></td>
                                <td class="px-5 py-3 font-medium"><?= htmlspecialchars($row['status']) ?></td>
                                <td class="px-5 py-3">
                                    <form action="../traitements/update_reservation.php" method="POST" class="flex gap-2">
                                        <input type="hidden" name="reservation_id" value="<?= (int)$row['id'] ?>">
                                        <select name="status" class="px-2 py-1 border border-slate-300 rounded-lg text-sm">
                                            <option value="en attente" <?= $row['status'] === 'en attente' ? 'selected' : '' ?>>en attente</option>
                                            <option value="confirmée" <?= $row['status'] === 'confirmée' ? 'selected' : '' ?>>confirmée</option>
                                            <option value="annulée" <?= $row['status'] === 'annulée' ? 'selected' : '' ?>>annulée</option>
                                        </select>
                                        <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm cursor-pointer">OK</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-5 py-6 text-center text-slate-500">Aucune réservation reçue.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php require_once 'footer.php'; ?>