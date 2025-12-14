<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once '../config.php';
require_once 'cors.php';

ob_clean();

// Handle JSON input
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

// Check authentication - support both session and request body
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
        
        $room_id = $input['room_id'] ?? 0;
        $check_in = $input['check_in'] ?? '';
        $check_out = $input['check_out'] ?? '';
        $guests = $input['guests'] ?? 1;
        $special_requests = $input['special_requests'] ?? '';
        $hold_until = $input['hold_until'] ?? null;
        
        // Validation
        if (empty($room_id) || empty($check_in) || empty($check_out)) {
            sendResponse(false, 'Room, check-in, and check-out dates are required');
        }
        
        // Calculate total amount
        $room = $_ADM->fetch("SELECT `price_per_night` FROM `rooms` WHERE `room_id`=?", [$room_id]);
        if (!$room) {
            sendResponse(false, 'Room not found');
        }
        
        $check_in_date = new DateTime($check_in);
        $check_out_date = new DateTime($check_out);
        $nights = $check_in_date->diff($check_out_date)->days;
        $total_amount = $room['price_per_night'] * $nights;
        
        // Create reservation
        try {
            $sql = "INSERT INTO `reservations` (`user_id`, `room_id`, `check_in`, `check_out`, `guests`, `total_amount`, `special_requests`, `hold_until`, `reservation_status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'hold')";
            $hold_until_datetime = $hold_until ? date('Y-m-d H:i:s', strtotime($hold_until)) : date('Y-m-d H:i:s', strtotime('+24 hours'));
            
            $_ADM->query($sql, [$user_id, $room_id, $check_in, $check_out, $guests, $total_amount, $special_requests, $hold_until_datetime]);
            $reservation_id = $_ADM->pdo->lastInsertId();
            
            sendResponse(true, 'Reservation created successfully (Hold)', [
                'reservation_id' => $reservation_id,
                'total_amount' => $total_amount,
                'hold_until' => $hold_until_datetime
            ]);
        } catch (Exception $e) {
            sendResponse(false, 'Reservation failed: ' . $e->getMessage());
        }
        break;
        
    case 'list':
        $reservations = $_ADM->fetchAll("SELECT r.*, rm.room_number, rm.room_type FROM `reservations` r JOIN `rooms` rm ON r.room_id = rm.room_id WHERE r.user_id=? ORDER BY r.created_at DESC", [$user_id]);
        sendResponse(true, 'Reservations retrieved', $reservations);
        break;
        
    case 'get':
        $reservation_id = $_GET['id'] ?? ($input['id'] ?? 0);
        $reservation = $_ADM->fetch("SELECT r.*, rm.room_number, rm.room_type, rm.price_per_night FROM `reservations` r JOIN `rooms` rm ON r.room_id = rm.room_id WHERE r.reservation_id=? AND r.user_id=?", [$reservation_id, $user_id]);
        if ($reservation) {
            sendResponse(true, 'Reservation retrieved', $reservation);
        } else {
            sendResponse(false, 'Reservation not found');
        }
        break;
        
    case 'confirm':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $reservation_id = $input['reservation_id'] ?? 0;
        
        // Update reservation status to confirmed and payment to paid
        $rowCount = $_ADM->rowCount("UPDATE `reservations` SET `reservation_status`='confirmed', `payment_status`='paid' WHERE `reservation_id`=? AND `user_id`=?", [$reservation_id, $user_id]);
        
        if ($rowCount > 0) {
            sendResponse(true, 'Reservation confirmed and payment processed');
        } else {
            sendResponse(false, 'Reservation not found or already processed');
        }
        break;
        
    case 'cancel':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $reservation_id = $input['reservation_id'] ?? 0;
        
        $rowCount = $_ADM->rowCount("UPDATE `reservations` SET `reservation_status`='cancelled', `payment_status`='cancelled' WHERE `reservation_id`=? AND `user_id`=?", [$reservation_id, $user_id]);
        
        if ($rowCount > 0) {
            sendResponse(true, 'Reservation cancelled');
        } else {
            sendResponse(false, 'Reservation not found');
        }
        break;
        
    default:
        sendResponse(false, 'Invalid action');
}

