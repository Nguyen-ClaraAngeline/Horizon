<?php
session_start();
require_once '../models/booking_model.php';
 
// Vérifie connexion utilisateur
if (!isset($_SESSION['user']['id'])) {
    header('Location: ../controllers/user_connection_controller.php');
    exit;
}
 
$userId = (int) $_SESSION['user']['id'];
$bookingId = 1 /* (int) $_SESSION['user']['bookid'] */;
 
// Ajoute réservation d'hotel si demandé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room_id'])) {
    $guests = $_POST['guests'];
    $totalNights = $_POST['totalNights'];
    $totalPrice = $_POST['totalPrice'];
    foreach ($_POST['room_id'] as $roomId) {
        addbookinghotel($roomId, $guests, $bookingId, $totalNights, $totalPrice);
    }
}

// Ajoute réservation de vol si demandé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flight_id'])) {
    $passengers = $_POST['passengers'];
    foreach ($_POST['flight_id'] as $flightId) {
        //addbookingflight($flightId, $passengers);
    }
}

// Suppression réservation si demandé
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


$hotelBookings = getHotelBookingsByUserId($userId);
// $flightBookings = getFlightBookingsByUserId($userId);

require_once '../views/booking_view.php';