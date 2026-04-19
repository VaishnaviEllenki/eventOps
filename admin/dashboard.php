<?php
// admin/dashboard.php
session_start();
require_once '../backend/config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch all events
$stmt = $pdo->query('SELECT * FROM events ORDER BY event_date DESC');
$events = $stmt->fetchAll();

// Check for session messages
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EventOps</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3182ce;
            --primary-hover: #2b6cb0;
            --bg: #f7fafc;
            --text-main: #2d3748;
            --text-muted: #718096;
            --border: #e2e8f0;
            --danger: #e53e3e;
            --success: #38a169;
        }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background-color: var(--bg);
            color: var(--text-main);
        }
        .navbar {
            background-color: #fff;
            padding: 16px 32px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            margin: 0;
            font-size: 20px;
            color: var(--primary);
        }
        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            margin-left: 20px;
            font-weight: 500;
        }
        .nav-links a:hover {
            color: var(--text-main);
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .btn {
            background-color: var(--primary);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: var(--primary-hover);
        }
        .btn-danger {
            background-color: var(--danger);
        }
        .btn-danger:hover {
            background-color: #c53030;
        }
        .alert {
            padding: 12px 16px;
            background-color: #c6f6d5;
            color: #22543d;
            border-radius: 6px;
            margin-bottom: 24px;
        }
        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        th {
            background-color: #edf2f7;
            font-weight: 600;
            color: var(--text-muted);
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #f7fafc;
        }
        .actions-cell {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal h2 { margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 10px; border: 1px solid var(--border);
            border-radius: 4px; box-sizing: border-box; font-family: inherit;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-secondary:hover { background: #cbd5e0; }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>EventOps Admin</h1>
    <div class="nav-links">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <a href="../index.html" target="_blank">View Site</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <?php if ($message): ?>
        <div class="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="header-actions">
        <h2>Manage Events</h2>
        <button class="btn" onclick="openModal('add')">&plus; Add New Event</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Link</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($event['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                    <td><?php echo htmlspecialchars($event['venue']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($event['register_link']); ?>" target="_blank" style="color:var(--primary);">Form</a></td>
                    <td class="actions-cell">
                        <button class="btn" style="padding: 6px 12px; font-size: 12px;" onclick='openModal("edit", <?php echo json_encode($event); ?>)'>Edit</button>
                        <form method="post" action="process_event.php" onsubmit="return confirm('Are you sure you want to delete this event?');" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 30px;">No events found. Start by adding one!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add/Edit Event Modal -->
<div class="modal-overlay" id="eventModal">
    <div class="modal">
        <h2 id="modalTitle">Add Event</h2>
        <form id="eventForm" method="post" action="process_event.php">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="eventId" value="">
            
            <div class="form-group">
                <label>Event Name</label>
                <input type="text" name="name" id="eventName" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="eventDesc" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Event Date</label>
                <input type="date" name="event_date" id="eventDate" required>
            </div>
            <div class="form-group">
                <label>Venue</label>
                <input type="text" name="venue" id="eventVenue" required>
            </div>
            <div class="form-group">
                <label>Google Form Link</label>
                <input type="url" name="register_link" id="eventLink" required>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn">Save Event</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode, data = null) {
        const modal = document.getElementById('eventModal');
        const title = document.getElementById('modalTitle');
        const action = document.getElementById('formAction');
        const form = document.getElementById('eventForm');
        
        if (mode === 'add') {
            title.textContent = 'Add New Event';
            action.value = 'add';
            form.reset();
            document.getElementById('eventId').value = '';
        } else if (mode === 'edit') {
            title.textContent = 'Edit Event';
            action.value = 'edit';
            document.getElementById('eventId').value = data.id;
            document.getElementById('eventName').value = data.name;
            document.getElementById('eventDesc').value = data.description;
            document.getElementById('eventDate').value = data.event_date;
            document.getElementById('eventVenue').value = data.venue;
            document.getElementById('eventLink').value = data.register_link;
        }
        
        modal.style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('eventModal').style.display = 'none';
    }
</script>

</body>
</html>
