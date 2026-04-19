<?php
$host = '127.0.0.1'; // Or 127.0.0.1;port=3307 if you changed it!
$user = 'root';
$pass = '';

try {
    // Connect without a specific database first
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read the SQL file
    $sql = file_get_contents('database.sql');

    if ($sql === false) {
        die("Could not read database.sql file.");
    }

    // Execute the queries
    $pdo->exec($sql);
    echo "<h2 style='color:green;'>Success! Database imported instantly via PHP.</h2>";
    echo "<p>You can now go to <a href='index.html'>the main site</a> or <a href='admin/login.php'>the admin panel</a>.</p>";
    
    // Self-delete or advise deletion for security
    echo "<p><i>Note: Please delete this setup_db.php file afterwards for security.</i></p>";

} catch (PDOException $e) {
    echo "<h2 style='color:red;'>Database Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>If you changed the port to 3307 earlier, make sure you open <b>setup_db.php</b> and change <code>\$host = '127.0.0.1';</code> to <code>\$host = '127.0.0.1;port=3307';</code></p>";
}
?>
