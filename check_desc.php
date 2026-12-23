<?php
require 'config.php';
$pdo = db();

// Check books table structure
$cols = $pdo->query("PRAGMA table_info(books)")->fetchAll(PDO::FETCH_COLUMN, 1);
echo "Books table columns: " . implode(", ", $cols) . "\n";

// Show all books with description
echo "\nAll books with description:\n";
$books = $pdo->query("SELECT id, title, description FROM books")->fetchAll(PDO::FETCH_ASSOC);
foreach ($books as $b) {
    echo "ID: " . $b['id'] . " Title: " . $b['title'] . "\n";
    echo "Description: " . ($b['description'] ?? 'NULL') . "\n\n";
}
?>