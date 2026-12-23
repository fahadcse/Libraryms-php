<?php
require 'config.php';
$pdo = db();

// Check issues count
$totalIssues = $pdo->query("SELECT COUNT(*) FROM issues")->fetchColumn();
echo "Total issues: $totalIssues\n";

// Check distinct member_ids
$members = $pdo->query("SELECT DISTINCT member_id FROM issues")->fetchAll(PDO::FETCH_COLUMN);
echo "Distinct member_ids: " . implode(", ", $members) . "\n";

// Check all issues with details
echo "\nAll issues:\n";
$issues = $pdo->query("SELECT i.id, b.title, m.name as member, i.member_id, i.status FROM issues i JOIN books b ON i.book_id=b.id JOIN members m ON i.member_id=m.id ORDER BY i.issue_date DESC")->fetchAll();
foreach ($issues as $i) {
    echo "ID:{$i['id']} Book:{$i['title']} Member:{$i['member']} (member_id:{$i['member_id']}) Status:{$i['status']}\n";
}

// Check members
echo "\nAll members:\n";
$members = $pdo->query("SELECT * FROM members")->fetchAll();
foreach ($members as $m) {
    echo "ID:{$m['id']} Name:{$m['name']} Active:{$m['is_active']}\n";
}

// Check books
echo "\nAll books:\n";
$books = $pdo->query("SELECT * FROM books")->fetchAll();
foreach ($books as $b) {
    echo "ID:{$b['id']} Title:{$b['title']} Copies:{$b['total_copies']}\n";
}
?>