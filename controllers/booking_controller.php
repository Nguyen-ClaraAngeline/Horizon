<?php
session_start();
require_once __DIR__ . '/../models/booking_model.php';
require_once __DIR__ . '/../models/booking_flight_model.php';

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header('Location: ../controllers/user_connection_controller.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// Handle deletion request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $bookingId = $_POST['delete_booking_id'];
    deleteBooking($bookingId, $userId);
    header('Location: ../controllers/booking_controller.php');
    exit;
}

// Handle new booking submission
if (isset($_POST['submit'])) {
    $checkin = $_POST['checkin_date'] ?? null;
    $checkout = $_POST['checkout_date'] ?? null;
    $guests = $_POST['guests'] ?? 0;
    $amount = $_SESSION['total_amount'] ?? 0;
    $nights = $_POST['total_night'] ?? 1;
    $roomIds = $_POST['room_id'] ?? [];
    $roomQtys = $_POST['room_qty'] ?? [];

    // Add hotel booking
    $bookingId = addBooking($userId, $checkin, $checkout, $guests, $nights, $amount, $roomIds, $roomQtys);

    // Add flight booking(s) if any
    $flightIds = $_POST['flight_id'] ?? [];

    // Normalize to array if single flight ID is given
    if (!is_array($flightIds)) {
        $flightIds = [$flightIds];
    }

    if (!empty($flightIds)) {
        addFlightBooking($bookingId, $flightIds);
    }

    header('Location: ../controllers/booking_controller.php');
    exit;
}

// Load bookings for display
$bookings = getBookingsByUser($userId);

require_once __DIR__ . '/../views/booking_view.php';
