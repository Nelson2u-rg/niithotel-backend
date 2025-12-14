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
        $room_number = $input['room_number'] ?? '';
        $items = $input['items'] ?? '';
        $total_amount = $input['total_amount'] ?? 0;
        $delivery_time = $input['delivery_time'] ?? null;
        $special_instructions = $input['special_instructions'] ?? '';
        
        if (empty($room_number) || empty($items) || $total_amount <= 0) {
            sendResponse(false, 'Room number, items, and total amount are required');
        }
        
        try {
            $sql = "INSERT INTO `room_service_orders` (`user_id`, `reservation_id`, `room_number`, `items`, `total_amount`, `delivery_time`, `special_instructions`) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $delivery_datetime = $delivery_time ? date('Y-m-d H:i:s', strtotime($delivery_time)) : null;
            
            $_ADM->query($sql, [$user_id, $reservation_id, $room_number, $items, $total_amount, $delivery_datetime, $special_instructions]);
            $order_id = $_ADM->pdo->lastInsertId();
            
            sendResponse(true, 'Room service order placed', ['order_id' => $order_id]);
        } catch (Exception $e) {
            sendResponse(false, 'Order failed: ' . $e->getMessage());
        }
        break;
        
    case 'list':
        $orders = $_ADM->fetchAll("SELECT * FROM `room_service_orders` WHERE `user_id`=? ORDER BY `created_at` DESC", [$user_id]);
        sendResponse(true, 'Orders retrieved', $orders);
        break;
        
    case 'get':
        $order_id = $_GET['id'] ?? ($input['id'] ?? 0);
        $order = $_ADM->fetch("SELECT * FROM `room_service_orders` WHERE `order_id`=? AND `user_id`=?", [$order_id, $user_id]);
        if ($order) {
            sendResponse(true, 'Order retrieved', $order);
        } else {
            sendResponse(false, 'Order not found');
        }
        break;
        
    default:
        sendResponse(false, 'Invalid action');
}

