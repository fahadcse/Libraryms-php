<?php
require 'config.php';
$pdo = db();
$pdo->exec("PRAGMA foreign_keys = ON");

// Add issue for Fahad (member_id=1) with book_id=1 (আর রাহিকুল মাখতুম)
$pdo->exec("INSERT INTO issues (book_id, member_id, due_date, status) VALUES (1, 1, DATE('now', '+14 days'), 'issued')");

echo "Inserted issue for Fahad\n";

// Verify
$issues = $pdo->query("SELECT i.id, b.title, m.name as member, i.member_id FROM issues i JOIN books b ON i.book_id=b.id JOIN members m ON i.member_id=m.id ORDER BY i.id")->fetchAll();
foreach ($issues as $i) {
    echo "Issue " . $i['id'] . ": Book [" . $i['title'] . "] -> Member [" . $i['member'] . "] (member_id: " . $i['member_id'] . ")\n";
}