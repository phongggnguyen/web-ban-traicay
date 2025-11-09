<?php
// delete_review.php
session_start();
include_once 'config.php';
include_once 'database.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header('HTTP/1.0 403 Forbidden');
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    $reviewId = intval($_GET['id']);
    $query = "DELETE FROM Reviews WHERE ReviewID = $reviewId";
    
    $result = $db->delete($query);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete review']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}