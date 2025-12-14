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

// Route handling
$action = $_GET['action'] ?? ($input['action'] ?? '');

switch ($action) {
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $name = $input['name'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        $cpassword = $input['cpassword'] ?? '';
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            sendResponse(false, 'All fields are required');
        }
        
        if ($password !== $cpassword) {
            sendResponse(false, 'Passwords do not match');
        }
        
        if (strlen($password) < 6) {
            sendResponse(false, 'Password must be at least 6 characters');
        }
        
        $existing = $_ADM->get($email);
        if ($existing) {
            sendResponse(false, 'Email already registered');
        }
        
        try {
            $_ADM->save($name, $email, $password);
            sendResponse(true, 'Registration successful', ['email' => $email]);
        } catch (Exception $e) {
            sendResponse(false, 'Registration failed: ' . $e->getMessage());
        }
        break;
        
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            sendResponse(false, 'Email and password are required');
        }
        
        if ($_ADM->verify($email, $password)) {
            $user = $_SESSION['admin'];
            sendResponse(true, 'Login successful', [
                'user_id' => $user['user_id'],
                'user_name' => $user['user_name'],
                'user_email' => $user['user_email']
            ]);
        } else {
            sendResponse(false, $_ADM->error ?: 'Invalid credentials');
        }
        break;
        
    case 'logout':
        unset($_SESSION['admin']);
        sendResponse(true, 'Logged out successfully');
        break;
        
    default:
        sendResponse(false, 'Invalid action');
}

