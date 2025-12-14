<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once '../config.php';
require_once 'cors.php';

ob_clean();

// Check admin authentication
if (!isset($_SESSION['admin'])) {
    ob_clean();
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Authentication required'], JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit();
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

$action = $_GET['action'] ?? 'dashboard';

try {
    switch ($action) {
        case 'dashboard':
            // Get all statistics
            $stats = [];
            
            // Total reservations
            $stats['total_reservations'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations`");
            
            // Pending reservations (hold status)
            $stats['pending_reservations'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations` WHERE `reservation_status`='hold'");
            
            // Confirmed reservations
            $stats['confirmed_reservations'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations` WHERE `reservation_status`='confirmed'");
            
            // Total revenue
            $stats['total_revenue'] = $_ADM->fetchValue("SELECT SUM(`total_amount`) as total FROM `reservations` WHERE `payment_status`='paid'") ?: 0;
            
            // Housekeeping requests
            $stats['pending_housekeeping'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `housekeeping_requests` WHERE `status`='pending'");
            
            // Room service orders
            $stats['active_orders'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `room_service_orders` WHERE `status` IN ('pending', 'preparing', 'out_for_delivery')");
            
            // Spa bookings
            $stats['pending_spa'] = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `spa_bookings` WHERE `status`='pending'");
            
            sendResponse(true, 'Dashboard data retrieved', $stats);
            break;
        
        case 'reservations':
            $reservations = $_ADM->fetchAll("SELECT r.*, rm.room_number, rm.room_type, u.user_name, u.user_email 
                                             FROM `reservations` r 
                                             JOIN `rooms` rm ON r.room_id = rm.room_id 
                                             JOIN `users` u ON r.user_id = u.user_id 
                                             ORDER BY r.created_at DESC");
            sendResponse(true, 'Reservations retrieved', $reservations);
            break;
        
        case 'housekeeping':
            $requests = $_ADM->fetchAll("SELECT h.*, u.user_name, u.user_email 
                                         FROM `housekeeping_requests` h 
                                         JOIN `users` u ON h.user_id = u.user_id 
                                         ORDER BY h.requested_at DESC");
            sendResponse(true, 'Housekeeping requests retrieved', $requests);
            break;
        
        case 'roomservice':
            $orders = $_ADM->fetchAll("SELECT rs.*, u.user_name, u.user_email 
                                       FROM `room_service_orders` rs 
                                       JOIN `users` u ON rs.user_id = u.user_id 
                                       ORDER BY rs.created_at DESC");
            sendResponse(true, 'Room service orders retrieved', $orders);
            break;
        
        case 'spa':
            $bookings = $_ADM->fetchAll("SELECT s.*, u.user_name, u.user_email 
                                         FROM `spa_bookings` s 
                                         JOIN `users` u ON s.user_id = u.user_id 
                                         ORDER BY s.booking_date DESC, s.booking_time DESC");
            sendResponse(true, 'Spa bookings retrieved', $bookings);
            break;
        
        case 'users':
            $users = $_ADM->fetchAll("SELECT `user_id`, `user_name`, `user_email` FROM `users` WHERE `user_id` != 1 ORDER BY `user_id` DESC");
            sendResponse(true, 'Users retrieved', $users);
            break;
        
        case 'update_status':
            $type = $_POST['type'] ?? '';
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? '';
            
            if (empty($type) || empty($id) || empty($status)) {
                sendResponse(false, 'Missing parameters');
            }
            
            $table = '';
            $id_field = '';
            
            switch ($type) {
                case 'reservation':
                    $table = 'reservations';
                    $id_field = 'reservation_id';
                    break;
                case 'housekeeping':
                    $table = 'housekeeping_requests';
                    $id_field = 'request_id';
                    break;
                case 'roomservice':
                    $table = 'room_service_orders';
                    $id_field = 'order_id';
                    break;
                case 'spa':
                    $table = 'spa_bookings';
                    $id_field = 'booking_id';
                    break;
                default:
                    sendResponse(false, 'Invalid type');
            }
            
            $rowCount = $_ADM->rowCount("UPDATE `{$table}` SET `status`=? WHERE `{$id_field}`=?", [$status, $id]);
            
            if ($rowCount > 0) {
                sendResponse(true, 'Status updated successfully');
            } else {
                sendResponse(false, 'Update failed');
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

