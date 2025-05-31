<?php
require_once __DIR__ . '/connection_db.php';
$userId = $_SESSION['user']['id'];

function addFlightBooking($bookingId, $userId, array $flights) {
    global $db;

    $sql = "INSERT INTO flightbook 
        (user_id, booking_id, flight_company, flight_depart_time, flight_arrive_time, city_depart, city_arrive, airport_depart, airport_arrive, flight_price, passengers)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);

    foreach ($flights as $flight) {
        $stmt->execute([
            $userId,
            $bookingId,
            $flight['flight_company'],
            $flight['flight_depart_time'],
            $flight['flight_arrive_time'],
            $flight['city_depart'],
            $flight['city_arrive'],
            $flight['airport_depart'],
            $flight['airport_arrive'],
            $flight['flight_price'],
            $flight['passengers']
        ]);
    }
}

function deleteFlightBookings($bookingId) {
    global $db;
    $stmt = $db->prepare("DELETE FROM flightbook WHERE booking_id = ?");
    $stmt->execute([$bookingId]);
}

function getFlightBookingsByUser($userId) {
    global $db;
    $stmt = $db->prepare("SELECT * FROM flightbook WHERE user_id = ? ORDER BY flight_depart_time");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
