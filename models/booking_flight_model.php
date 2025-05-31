<?php
require_once __DIR__ . '/connection_db.php';

function addFlightBooking($bookingId, array $flightIds) {
    global $db;
    $stmt = $db->prepare("INSERT INTO flightbook (flight_id, booking_id) VALUES (?, ?)");
    foreach ($flightIds as $flightId) {
        $stmt->execute([$flightId, $bookingId]);
    }
}

function deleteFlightBookings($bookingId) {
    global $db;
    $stmt = $db->prepare("DELETE FROM flightbook WHERE booking_id = ?");
    $stmt->execute([$bookingId]);
}

function getFlightBookingsByUser($userId) {
    global $db;
    $sql = "
        SELECT b.booking_id, f.flight_id, f.flight_depart_time, f.flight_arrive_time, 
               a1.airport_name AS depart_airport, a2.airport_name AS arrive_airport,
               f.flight_price, fc.flight_company_name
        FROM booking b
        JOIN flightbook fb ON b.booking_id = fb.booking_id
        JOIN flight f ON fb.flight_id = f.flight_id
        JOIN airport a1 ON f.airport_depart_id = a1.airport_id
        JOIN airport a2 ON f.airport_arrive_id = a2.airport_id
        JOIN flight_company fc ON f.flight_company_id = fc.flight_company_id
        WHERE b.user_id = ?
        ORDER BY f.flight_depart_time
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
