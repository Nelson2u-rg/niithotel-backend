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
        $request_type = $input['request_type'] ?? 'cleaning';
        $description = $input['description'] ?? '';
        $priority = $input['priority'] ?? 'medium';
        
        if (empty($room_number)) {
            sendResponse(false, 'Room number is required');
        }
        
        try {
            $sql = "INSERT INTO `housekeeping_requests` (`user_id`, `reservation_id`, `room_number`, `request_type`, `description`, `priority`) VALUES (?, ?, ?, ?, ?, ?)";
            $_ADM->query($sql, [$user_id, $reservation_id, $room_number, $request_type, $description, $priority]);
            $request_id = $_ADM->pdo->lastInsertId();
            
            sendResponse(true, 'Housekeeping request submitted', ['request_id' => $request_id]);
        } catch (Exception $e) {
            sendResponse(false, 'Request failed: ' . $e->getMessage());
        }
        break;
        
    case 'list':
        $requests = $_ADM->fetchAll("SELECT * FROM `housekeeping_requests` WHERE `user_id`=? ORDER BY `requested_at` DESC", [$user_id]);
        sendResponse(true, 'Requests retrieved', $requests);
        break;
        
    case 'get':
        $request_id = $_GET['id'] ?? ($input['id'] ?? 0);
        $request = $_ADM->fetch("SELECT * FROM `housekeeping_requests` WHERE `request_id`=? AND `user_id`=?", [$request_id, $user_id]);
        if ($request) {
            sendResponse(true, 'Request retrieved', $request);
        } else {
            sendResponse(false, 'Request not found');
        }
        break;
        
    default:
        sendResponse(false, 'Invalid action');
}

