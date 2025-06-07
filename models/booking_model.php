<?php
require_once __DIR__ . '/connection_db.php';
$userId = $_SESSION['user']['id'];

function getBookingsByUser($userId) {
    global $db;
    try {
        $sql = "SELECT hotel_booking.*, GROUP_CONCAT(room.room_name SEPARATOR ', ') AS room_names
                FROM hotel_booking
                LEFT JOIN roombook ON hotel_booking.booking_id = roombook.booking_id
                LEFT JOIN room ON roombook.room_id = room.room_id
                WHERE hotel_booking.user_id = ?
                GROUP BY hotel_booking.booking_id
                ORDER BY hotel_booking.checkin_date DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}

function getFlightBookingByUser($userId) {
    global $db;
    try {
        $sql = "
            SELECT 
                fb.*,
                f.flight_number,
                f.flight_depart_time,
                f.flight_arrive_time,
                f.flight_price,
                dep_airport.airport_name AS depart_airport,
                arr_airport.airport_name AS arrive_airport,
                dep_city.city_name AS depart_city,
                arr_city.city_name AS arrive_city
            FROM flight_booking fb
            JOIN flight f ON fb.flight_id = f.flight_id
            JOIN airport dep_airport ON f.airport_depart_id = dep_airport.airport_id
            JOIN airport arr_airport ON f.airport_arrive_id = arr_airport.airport_id
            JOIN city dep_city ON f.city_depart_id = dep_city.city_id
            JOIN city arr_city ON f.city_arrive_id = arr_city.city_id
            WHERE fb.user_id = ?
            ORDER BY fb.id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur lors de la récupération des réservations de vol : " . $e->getMessage());
    }
}


function getActivityBookingUser($userId) {
    global $db;
    try{
        // A faire quand la base de données a été finaliser
        $sql = "
            SELECT ab.*, a.activity_name, a.start_time, a.end_time, a.price, c.city_name, GROUP_CONCAT(t.theme_name SEPARATOR ', ') AS themes
            FROM activity_booking ab
            JOIN activity a ON ab.activity_id = a.activity_id
            JOIN city c ON a.city_id = c.city_id
            LEFT JOIN activity_theme at ON a.activity_id = at.activity_id
            LEFT JOIN theme t ON at.theme_id = t.theme_id
            WHERE ab.user_id = ?
            GROUP BY ab.id
            ORDER BY ab.id DESC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur lors de la récupération des réservations d'activité : " . $e->getMessage());
    }
}

function getCircuitBookingUser($userId) {
    global $db;
    try {
        $sql = "SELECT cb.*, 
                       f.flight_number, 
                       hb.checkin_date, hb.checkout_date,
                       ab.activity_id, a.activity_name
                FROM circuit_booking cb
                JOIN flight f ON cb.flight_id = f.flight_id
                JOIN hotel_booking hb ON cb.hotel_booking_id = hb.booking_id
                JOIN activity_booking ab ON cb.activity_booking_id = ab.id
                JOIN activity a ON ab.activity_id = a.activity_id
                WHERE cb.user_id = ?
                ORDER BY cb.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur lors de la récupération des circuits : " . $e->getMessage());
    }
}


function addBooking($userId, $checkin, $checkout, $guests, $nights, $amount, $roomIds, $roomQtys) {
    global $db;
    try {
        $stmt = $db->prepare("INSERT INTO hotel_booking (user_id, checkin_date, checkout_date, guests, total_night, total_amount)
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $checkin, $checkout, $guests, $nights, $amount]);

        $bookingId = $db->lastInsertId();

        for ($i = 0; $i < count($roomIds); $i++) {
            for ($j = 0; $j < $roomQtys[$i]; $j++) {
                $stmtRoom = $db->prepare("INSERT INTO roombook (room_id, booking_id) VALUES (?, ?)");
                $stmtRoom->execute([$roomIds[$i], $bookingId]);
            }
        }

        return $bookingId;
    } catch (PDOException $e) {
        die("Erreur lors de la réservation : " . $e->getMessage());
    }
}

function addFlightBooking($userId, $flightId, $guests, $flight_price) {
    global $db;
    try {
        $totalPrice = $guests * $flight_price;

        $stmt = $db->prepare("INSERT INTO flight_booking (user_id, flight_id, guests, price)
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $flightId, $guests, $totalPrice]);

        return $db->lastInsertId();
    } catch (PDOException $e) {
        die("Erreur lors de la réservation du vol : " . $e->getMessage());
    }
}

function addActivityBooking($userId, $activityId, $participants, $amount) {
    global $db;
    try {
        $totalAmount = $participants * $amount;

        $stmt = $db->prepare("INSERT INTO activity_booking (user_id, activity_id, participants, amount)
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $activityId, $participants, $totalAmount]);

        return $db->lastInsertId();
    } catch (PDOException $e) {
        die("Erreur lors de la réservation d'activité : " . $e->getMessage());
    }
}

function addCircuitBooking($userId, $flightId, $hotelBookingId, $activityBookingId, $people, $totalPrice) {
    global $db;
    try {
        $stmt = $db->prepare("INSERT INTO circuit_booking (user_id, flight_id, hotel_booking_id, activity_booking_id, people, total_price)
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $flightId, $hotelBookingId, $activityBookingId, $people, $totalPrice]);

        return $db->lastInsertId();
    } catch (PDOException $e) {
        die("Erreur lors de la réservation du circuit : " . $e->getMessage());
    }
}


function deleteBooking($bookingId, $userId) {
    global $db;
    try {
        $stmt1 = $db->prepare("DELETE FROM roombook WHERE booking_id = ?");
        $stmt1->execute([$bookingId]);

        $stmt2 = $db->prepare("DELETE FROM hotel_booking WHERE booking_id = ? AND user_id = ?");
        $stmt2->execute([$bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}

function deleteFlightBooking($flight_bookingId, $userId) {
    global $db;
    try {
        $stmt = $db->prepare("DELETE FROM flight_booking WHERE id = ? AND user_id = ?");
        $stmt->execute([$flight_bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression du vol : " . $e->getMessage());
    }
}

function deleteActivityBooking($activity_bookingId, $userId) {
    global $db;
    try {
        $stmt = $db->prepare("DELETE FROM activity_booking WHERE id = ? AND user_id = ?");
        $stmt->execute([$activity_bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression d'activité : " . $e->getMessage());
    }
}
