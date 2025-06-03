<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="../public/css/header.css" />
    <link rel="stylesheet" href="../public/css/footer.css" />
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        h1 { color: #333; }
        .booking {
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .booking p { margin: 5px 0; }
        .delete-button {
            margin-top: 10px;
            padding: 5px 10px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .delete-button:hover { background-color: #c82333; }
 
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .message.success { background-color: #d4edda; color: #155724; }
        .message.error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
 
<!-- hotel -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="message success"><?= htmlspecialchars($_SESSION['message']) ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
 
<?php if (isset($_SESSION['error'])): ?>
    <div class="message error"><?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
 
<h2>Réservations Hôtel</h2>
<?php if (!empty($hotelBookings)): ?>
    <?php foreach ($hotelBookings as $booking): ?>
        <div class="booking">
            
            <p><strong>Hôtel :</strong> <?= htmlspecialchars($booking['hotel_name']) ?></p>
            <p><strong>Chambre :</strong> <?= htmlspecialchars($booking['room_name']) ?></p>
            <p><strong>Ville :</strong> <?= htmlspecialchars($booking['city_name']) ?></p>
            <p><strong>Prix :</strong> <?= htmlspecialchars($booking['totalPrice']) ?></p>
            <p><strong>Nuits :</strong> <?= htmlspecialchars($booking['totalNights']) ?></p>
            <form method="post" onsubmit="return confirm('Supprimer cette réservation ?');">
                <input type="hidden" name="delete_booking_id" value="<?= (int) $booking['roombook_id'] ?>"> <!-- MODIFIE CA ET AJOUTE UNE SUPRESSION PAR BOOKED ELEMENTS -->
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation hôtel.</p>
<?php endif; ?>
<!-- Vol -->
<h3>Réservations Hôtel</h3>
<?php if (!empty($flightBookings)): ?>
    <?php foreach ($flightBookings as $booking): ?>
        <div class="booking">
            <p><strong>Vol :</strong> <?= htmlspecialchars($booking['flight_number']) ?></p>
            <p><strong>Compagnie :</strong> <?= htmlspecialchars($booking['flight_company_name']) ?></p>
            <p><strong>Aéroport de Départ :</strong> <?= htmlspecialchars($booking['airport_depart_name']) ?></p>
            <p><strong>Aéroport de d'arrivée :</strong> <?= htmlspecialchars($booking['airport_arrive_name']) ?></p>
            <p><strong>Départ Temps :</strong> <?= htmlspecialchars($booking['flight_depart_time']) ?></p>
            <p><strong>Arrivée Temps :</strong> <?= htmlspecialchars($booking['flight_arrive_time']) ?></p>
            <form method="post" onsubmit="return confirm('Supprimer cette réservation ?');">
                <input type="hidden" name="delete_booking_id" value="<?= (int) $booking['flightbook_id'] ?>"> <!-- MODIFIE CA ET AJOUTE UNE SUPRESSION PAR BOOKED ELEMENTS -->
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation vol.</p>
<?php endif; ?>
 
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>