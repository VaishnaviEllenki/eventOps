<?php
// backend/api/get_events.php

header('Content-Type: application/json');
// Allow CORS if frontend and backend differ in domain (not necessary if same host, but good practice)
header("Access-Control-Allow-Origin: *"); 

require_once '../config.php';

try {
    $stmt = $pdo->query('SELECT id, name, description, event_date, venue, register_link FROM events ORDER BY event_date ASC');
    $events = $stmt->fetchAll();
    
    echo json_encode(['status' => 'success', 'data' => $events]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Could not fetch events']);
}
?>
