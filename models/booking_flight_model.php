<?php
require_once __DIR__ . '/connection_db.php';
$userId = $_SESSION['user']['id'];

function addFlightBooking($bookingId, $userId, $flights) {
    error_log("addFlightBooking called with bookingId=$bookingId and userId=$userId");
    global $db;

    $sql = "INSERT INTO flightbook (
                user_id, booking_id, flight_id, flight_company,
                flight_depart_time, flight_arrive_time, city_depart, city_arrive,
                airport_depart, airport_arrive, flight_price, passengers
            ) VALUES (
                :user_id, :booking_id, :flight_id, :flight_company,
                :flight_depart_time, :flight_arrive_time, :city_depart, :city_arrive,
                :airport_depart, :airport_arrive, :flight_price, :passengers
            )";

    $stmt = $db->prepare($sql);

    foreach ($flights as $flight) {
        try {
            $stmt->execute([
                ':user_id' => $userId,
                ':booking_id' => $bookingId,
                ':flight_id' => $flight['flight_id'],
                ':flight_company' => $flight['flight_company_name'],
                ':flight_depart_time' => $flight['flight_depart_time'],
                ':flight_arrive_time' => $flight['flight_arrive_time'],
                ':city_depart' => $flight['depart_airport_name'],
                ':city_arrive' => $flight['arrive_airport_name'],
                ':airport_depart' => $flight['depart_airport_name'],
                ':airport_arrive' => $flight['arrive_airport_name'],
                ':flight_price' => $flight['flight_price'],
                ':passengers' => 1 // A changer mais pour test
            ]);
            error_log("flight booking inserted for flight_id: " . $flight['flight_id']);
        } catch (PDOException $e) {
            error_log("Error inserting flight booking: " . $e->getMessage());
        }
    }
    error_log("Error inserting flight booking: " . $e->getMessage());
}

function deleteFlightBookings($bookingId) {
    global $db;

    try {
        $stmt = $db->prepare("DELETE FROM flightbook WHERE booking_id = ?");
        $stmt->execute([$bookingId]);
    } catch (PDOException $e) {
        error_log("Error deleting flight bookings: " . $e->getMessage());
    }
}

function getFlightBookingsByUser($userId) {
    global $db;

    try {
        $stmt = $db->prepare("SELECT * FROM flightbook WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching flight bookings: " . $e->getMessage());
        return [];
    }
}
