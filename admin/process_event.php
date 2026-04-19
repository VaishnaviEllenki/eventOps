<?php
// admin/process_event.php
session_start();
require_once '../backend/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $stmt = $pdo->prepare('INSERT INTO events (name, description, event_date, venue, register_link) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['event_date'],
            $_POST['venue'],
            $_POST['register_link']
        ]);
        $_SESSION['message'] = "Event added successfully!";
        
    } elseif ($action == 'edit') {
        $stmt = $pdo->prepare('UPDATE events SET name=?, description=?, event_date=?, venue=?, register_link=? WHERE id=?');
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['event_date'],
            $_POST['venue'],
            $_POST['register_link'],
            $_POST['id']
        ]);
        $_SESSION['message'] = "Event updated successfully!";
        
    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare('DELETE FROM events WHERE id=?');
        $stmt->execute([$_POST['id']]);
        $_SESSION['message'] = "Event deleted successfully!";
    }
}

header('Location: dashboard.php');
exit;
?>
