<?php
require_once 'connection_db.php';

// Get hotel bookings (guests number + room details)
function getHotelBookingsByUserId(int $userId): array {
    global $db;

    $sql = "
        SELECT 
            b.booking_id,
            b.guests,
            h.hotel_name,
            c.city_name,
            rb.checkin_date,
            rb.checkout_date,
            r.room_name,
            r.room_price,
            DATEDIFF(rb.checkout_date, rb.checkin_date) AS nights
        FROM booking b
        JOIN roombook rb ON rb.booking_id = b.booking_id
        JOIN room r ON rb.room_id = r.room_id
        JOIN hotel h ON r.hotel_id = h.hotel_id
        JOIN city c ON h.city_id = c.city_id
        WHERE b.user_id = :userId AND b.hotel_id IS NOT NULL
        ORDER BY rb.checkin_date DESC
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute(['userId' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get flight bookings and their passengers
function getFlightBookingsByUserId(int $userId): array {
    global $db;

    $sql = "
        SELECT 
            b.booking_id,
            b.guests,
            f.flight_number,
            fc.flight_company_name
            -- Add passenger info retrieval here if exists
        FROM booking b
        JOIN flight f ON b.flight_id = f.flight_id
        JOIN flight_company fc ON f.flight_company_id = fc.flight_company_id
        WHERE b.user_id = :userId AND b.flight_id IS NOT NULL
        ORDER BY b.booking_id DESC
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute(['userId' => $userId]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $bookings;
}

// Supprime une réservation
function deleteBooking(int $bookingId, int $userId): bool {
    global $db;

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
