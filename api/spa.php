<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once '../config.php';
require_once 'cors.php';

ob_clean();

$input = null;
$rawInput = file_get_contents('php://input');
if (!empty($rawInput)) {
    $input = json_decode($rawInput, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $input = null;
    }
}

function sendResponse($success, $message, $data = null) {
    ob_clean();
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit();
}

$user_id = null;
if (isset($_SESSION['admin'])) {
    $user_id = $_SESSION['admin']['user_id'];
} elseif (isset($input['user_id'])) {
    $user_id = $input['user_id'];
}

if (!$user_id) {
    sendResponse(false, 'Authentication required');
}
$action = $_GET['action'] ?? ($input['action'] ?? '');

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $reservation_id = $input['reservation_id'] ?? null;
        $service_type = $input['service_type'] ?? '';
        $booking_date = $input['booking_date'] ?? '';
        $booking_time = $input['booking_time'] ?? '';
        $duration = $input['duration'] ?? 60;
        $guests = $input['guests'] ?? 1;
        $total_amount = $input['total_amount'] ?? 0;
        $special_requests = $input['special_requests'] ?? '';
        
        if (empty($service_type) || empty($booking_date) || empty($booking_time) || $total_amount <= 0) {
            sendResponse(false, 'Service type, booking date, time, and amount are required');
        }
        
        try {
            $sql = "INSERT INTO `spa_bookings` (`user_id`, `reservation_id`, `service_type`, `booking_date`, `booking_time`, `duration`, `guests`, `total_amount`, `special_requests`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $_ADM->query($sql, [$user_id, $reservation_id, $service_type, $booking_date, $booking_time, $duration, $guests, $total_amount, $special_requests]);
            $booking_id = $_ADM->pdo->lastInsertId();
            
            sendResponse(true, 'Spa session booked', ['booking_id' => $booking_id]);
        } catch (Exception $e) {
            sendResponse(false, 'Booking failed: ' . $e->getMessage());
        }
        break;
        
    case 'list':
        $bookings = $_ADM->fetchAll("SELECT * FROM `spa_bookings` WHERE `user_id`=? ORDER BY `booking_date` DESC, `booking_time` DESC", [$user_id]);
        sendResponse(true, 'Bookings retrieved', $bookings);
        break;
        
    case 'get':
        $booking_id = $_GET['id'] ?? ($input['id'] ?? 0);
        $booking = $_ADM->fetch("SELECT * FROM `spa_bookings` WHERE `booking_id`=? AND `user_id`=?", [$booking_id, $user_id]);
        if ($booking) {
            sendResponse(true, 'Booking retrieved', $booking);
        } else {
            sendResponse(false, 'Booking not found');
        }
        break;
        
    case 'cancel':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $booking_id = $input['booking_id'] ?? 0;
        
        $rowCount = $_ADM->rowCount("UPDATE `spa_bookings` SET `status`='cancelled', `payment_status`='cancelled' WHERE `booking_id`=? AND `user_id`=?", [$booking_id, $user_id]);
        
        if ($rowCount > 0) {
            sendResponse(true, 'Spa booking cancelled');
        } else {
            sendResponse(false, 'Booking not found');
        }
        break;
        
    default:
        sendResponse(false, 'Invalid action');
}

