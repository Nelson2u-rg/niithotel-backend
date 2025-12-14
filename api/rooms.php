<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once '../config.php';
require_once 'cors.php';

ob_clean();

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

$action = $_GET['action'] ?? 'list';

try {
    switch ($action) {
        case 'list':
            // Get available rooms for a date range
            $check_in = $_GET['check_in'] ?? '';
            $check_out = $_GET['check_out'] ?? '';
            
            if (!empty($check_in) && !empty($check_out)) {
                // Get rooms that are NOT booked for the date range
                $sql = "SELECT r.* FROM `rooms` r 
                        WHERE r.`status` = 'available' 
                        AND r.`room_id` NOT IN (
                            SELECT DISTINCT `room_id` FROM `reservations` 
                            WHERE `reservation_status` IN ('hold', 'confirmed')
                            AND (
                                (`check_in` <= ? AND `check_out` > ?) OR
                                (`check_in` < ? AND `check_out` >= ?) OR
                                (`check_in` >= ? AND `check_out` <= ?)
                            )
                        )";
                $rooms = $_ADM->fetchAll($sql, [$check_out, $check_in, $check_out, $check_in, $check_in, $check_out]);
            } else {
                // Get all available rooms
                $rooms = $_ADM->fetchAll("SELECT * FROM `rooms` WHERE `status`='available' ORDER BY `price_per_night` ASC");
            }
            
            sendResponse(true, 'Rooms retrieved', $rooms);
            break;
            
        case 'get':
            $room_id = $_GET['id'] ?? 0;
            if (empty($room_id)) {
                sendResponse(false, 'Room ID is required');
            }
            $room = $_ADM->fetch("SELECT * FROM `rooms` WHERE `room_id`=?", [$room_id]);
            if ($room) {
                sendResponse(true, 'Room retrieved', $room);
            } else {
                sendResponse(false, 'Room not found');
            }
            break;
            
        default:
            sendResponse(false, 'Invalid action');
    }
} catch (PDOException $e) {
    sendResponse(false, 'Database error: ' . $e->getMessage(), []);
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage(), []);
}

