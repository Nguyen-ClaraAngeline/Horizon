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
    deleteFlightBookings($bookingId);
    header('Location: ../controllers/booking_controller.php');
    exit;
}

// Handle new booking submission
if (isset($_POST['submit'])) {
    $checkin = $_POST['checkin_date'] ?? null;
    $checkout = $_POST['checkout_date'] ?? null;
    $guests = (int)($_POST['guests'] ?? 0);
    $amount = $_SESSION['total_amount'] ?? 0;
    $nights = (int)($_POST['total_night'] ?? 1);
    $roomIds = $_POST['room_id'] ?? [];
    $roomQtys = $_POST['room_qty'] ?? [];

    // Add hotel booking
    $bookingId = addBooking($userId, $checkin, $checkout, $guests, $nights, $amount, $roomIds, $roomQtys);

    // Handle flight data if submitted
    if (isset($_POST['flights']) && is_array($_POST['flights'])) {
        addFlightBooking($bookingId, $userId, $_POST['flights']);
    }

    header('Location: ../controllers/booking_controller.php');
    exit;
}

// Load bookings for display
$bookings = getBookingsByUser($userId);
$flightBookings = getFlightBookingsByUser($userId);

require_once __DIR__ . '/../views/booking_view.php';
