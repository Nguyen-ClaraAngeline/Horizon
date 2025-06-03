<?php
session_start();
require_once '../models/booking_model.php';

if (!isset($_SESSION['user']['id'])) {
    header('Location: ../controllers/user_connection_controller.php');
    exit;
}

$userId = (int) $_SESSION['user']['id'];

// Supprimer une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $bookingId = (int) $_POST['delete_booking_id'];
    if (deleteBooking($bookingId, $userId)) {
        $_SESSION['message'] = "Réservation supprimée avec succès.";
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression de la réservation.";
    }
    header('Location: ../views/booking_view.php');
    exit;
}

// Récupérer les réservations
$hotelBookings = getHotelBookingsByUserId($userId);
$flightBookings = getFlightBookingsByUserId($userId);

require_once '../views/booking_view.php';
