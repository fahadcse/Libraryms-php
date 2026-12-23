<?php
require 'config.php';
$pdo = db();

// Check users table structure
$cols = $pdo->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_COLUMN, 1);
echo "Users table columns: " . implode(", ", $cols) . "\n";

// Check if unique_id exists
if (in_array('unique_id', $cols)) {
    echo "unique_id column EXISTS\n";
    $stmt = $pdo->prepare("SELECT id, username, unique_id FROM users");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($users as $u) {
        echo "ID: " . $u['id'] . " Username: " . $u['username'] . " UniqueID: " . ($u['unique_id'] ?? 'NULL') . "\n";
    }
} else {
    echo "unique_id column DOES NOT EXISTS\n";
}

// Check current user
$user = currentUser();
echo "\nCurrent user: " . print_r($user, true) . "\n";
if ($user) {
    echo "User unique_id: " . ($user['unique_id'] ?? 'NOT SET') . "\n";
}
?>