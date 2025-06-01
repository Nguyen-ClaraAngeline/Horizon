<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .home-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .booking {
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .booking p {
            margin: 5px 0;
        }
        .delete-button {
            margin-top: 10px;
            padding: 5px 10px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .delete-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<h1>Mes Réservations</h1>

<?php if (!empty($bookings)): ?>
    <?php foreach ($bookings as $booking): ?>
        <div class="booking">
            <p><strong>Check-in :</strong> <?= htmlspecialchars($booking['checkin_date']) ?></p>
            <p><strong>Check-out :</strong> <?= htmlspecialchars($booking['checkout_date']) ?></p>
            <p><strong>Voyageurs :</strong> <?= htmlspecialchars($booking['guests']) ?></p>
            <p><strong>Montant :</strong> <?= htmlspecialchars($booking['total_amount']) ?> €</p>
            <p><strong>Chambres :</strong> <?= htmlspecialchars($booking['room_names']) ?></p>
            <form method="post" onsubmit="return confirm('Supprimer cette réservation ?');">
                <input type="hidden" name="delete_booking_id" value="<?= $booking['booking_id'] ?>">
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation hotel</p>
<?php endif; ?>

<?php if (!empty($flightBookings)): ?>
    <?php foreach ($flightBookings as $flight): ?>
        <div class="booking">
            <p><strong>Compagnie :</strong> <?= htmlspecialchars($flight['flight_company']) ?></p>
            <p><strong>De :</strong> <?= htmlspecialchars($flight['airport_depart']) ?></p>
            <p><strong>À :</strong> <?= htmlspecialchars($flight['airport_arrive']) ?></p>
            <p><strong>Départ :</strong> <?= htmlspecialchars($flight['local_depart_time']) ?></p>
            <p><strong>Arrivée :</strong> <?= htmlspecialchars($flight['local_arrive_time']) ?></p>
            <p><strong>Durée :</strong> <?= htmlspecialchars($flight['flight_duration']) ?></p>
            <p><strong>Prix unitaire :</strong> <?= htmlspecialchars($flight['flight_price']) ?> €</p>
            <p><strong>Passagers :</strong> <?= htmlspecialchars($flight['passengers']) ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation vol</p>
<?php endif; ?>


<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>