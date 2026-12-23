<?php
require 'config.php';
$pdo = db();
$pdo->exec("PRAGMA foreign_keys = ON");

echo "=== All Issues ===\n";
$issues = $pdo->query("SELECT i.id, b.title, m.name as member, i.member_id FROM issues i JOIN books b ON i.book_id=b.id JOIN members m ON i.member_id=m.id ORDER BY i.id")->fetchAll();
foreach ($issues as $i) {
    echo "Issue " . $i['id'] . ": Book [" . $i['title'] . "] -> Member [" . $i['member'] . "] (member_id: " . $i['member_id'] . ")\n";
}

echo "\nAll members:\n";
$members = $pdo->query("SELECT * FROM members")->fetchAll(PDO::FETCH_ASSOC);
foreach ($members as $m) {
    echo "Member ID: " . $m['id'] . " Name: " . $m['name'] . "\n";
}
?>