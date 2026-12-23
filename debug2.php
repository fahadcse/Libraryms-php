<?php
$pdo = new PDO('sqlite:C:\xampp\htdocs\Libraryms\library.db');
echo "=== Members Table ===\n";
$rows = $pdo->query("SELECT id, name, user_id FROM members")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "Member ID: " . $row['id'] . " Name: " . $row['name'] . " user_id: " . ($row['user_id'] ?? 'NULL') . "\n";
}
echo "\n=== Users Table ===\n";
$users = $pdo->query("SELECT id, username, unique_id FROM users")->fetchAll(PDO::FETCH_ASSOC);
foreach ($users as $user) {
    echo "User ID: " . $user['id'] . " Username: " . $user['username'] . " unique_id: " . ($user['unique_id'] ?? 'NULL') . "\n";
}
?>