<?php
require_once __DIR__. '/../models/connection_db.php';
 
// Récupère réservations hôtel d'un utilisateur
function getHotelBookingsByUserId(int $userId): array {
    global $db;
 
    $sql = "
        SELECT
            rb.roombook_id,
            r.room_name,    
            rb.guests,
            rb.totalNights,
            rb.totalPrice,
            h.hotel_name,
            c.city_name
        FROM booking b
        JOIN booking_roombook br ON b.booking_id = br.booking_id
        JOIN roombook rb ON br.roombook_id = rb.roombook_id
        JOIN room r ON rb.room_id = r.room_id
        JOIN hotel h ON r.hotel_id = h.hotel_id
        JOIN city c ON h.city_id = c.city_id
        WHERE b.user_id = :userId;
        ORDER BY roombook_id DESC
    ";
 
    $stmt = $db->prepare($sql);
    $stmt->execute([':userId' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 
// // Récupère réservations vol d'un utilisateur
// function getFlightBookingsByUserId(int $userId): array {
//     global $db;
 
//     $sql = "
//         SELECT
//             fb.flightbook_id,     
//             fb.passenger_nbr,
//             f.flight_number,
//             fc.flight_company_name,
//             f.airport_depart_name,
//             f.airport_arrive_name,
//             f.flight_depart_time,
//             f.flight_arrive_time
//         FROM booking b
//         JOIN booking_flightbook bf ON b.booking_id = bf.booking_id
//         JOIN flightbook fb ON bf.flightbook_id = fb.flightbook_id
//         JOIN flight f ON fb.flight_id = f.flight_id
//         JOIN flight_company fc ON f.flight_company_id = fc.flight_company_id
//         JOIN airport ad ON f.flight_depart_id = ad.airport_id
//         JOIN airport aa ON f.flight_arrive_id = aa.airport_id
//         WHERE b.user_id = :userId;
//     ";
 
//     $stmt = $db->prepare($sql);
//     $stmt->execute([':userId' => $userId]);
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }

// Ajoute une à plusieurs réservations (hotels uniquement)
function addbookinghotel($userId, $roomId, $guests, $totalNights, $totalPrice) {
    global $db;

    // Étape 1 : insérer dans la table booking
    $stmt = $db->prepare("INSERT INTO booking (user_id) VALUES (?)");
    $stmt->execute([$userId]);

    $bookingId = $db->lastInsertId();

    // Étape 2 : calculer les dates (par défaut maintenant et maintenant + totalNights)
    $checkInDate = date('Y-m-d');
    $checkOutDate = date('Y-m-d', strtotime("+$totalNights days"));

    // Étape 3 : insérer dans roombook AVEC booking_id
    $stmt = $db->prepare("INSERT INTO roombook (booking_id, room_id, guests, totalNights, totalPrice, check_in_date, check_out_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$bookingId, $roomId, $guests, $totalNights, $totalPrice, $checkInDate, $checkOutDate]);
}
 
// Ajoute une à plusieurs réservations (flight uniquement)
function addbookingflight($flightId, $passengers, $bookingId) {
    global $db;

    $stmt = $db->prepare("INSERT INTO flightbook (flight_id, passenger_nbr) VALUES (?, ?)");
    $stmt->execute([$flightId, $passengers]);

    $flightbookId = $db->lastInsertId();

    $stmt = $db->prepare("INSERT INTO booking_flightbook (booking_id, flightbook_id) VALUES (?, ?)");
    $stmt->execute([$bookingId, $flightbookId]);
}


// Supprime une réservation (hôtel ou vol)
function deleteBooking(int $bookingId, int $userId): bool {
    global $db;
 
    // Vérifie que la réservation appartient bien à l'utilisateur
    $checkSql = "SELECT booking_id FROM booking WHERE booking_id = :bookingId AND user_id = :userId";
    $checkStmt = $db->prepare($checkSql);
    $checkStmt->execute(['bookingId' => $bookingId, 'userId' => $userId]);
    if (!$checkStmt->fetch()) {
    return false;
}
 
    $sql = "DELETE FROM booking WHERE booking_id = :bookingId";
    $stmt = $db->prepare($sql);
    return $stmt->execute(['bookingId' => $bookingId]);
}
 